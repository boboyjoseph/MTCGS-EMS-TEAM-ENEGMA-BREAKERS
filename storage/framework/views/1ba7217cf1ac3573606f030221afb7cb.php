<div class="calendar-widget" id="calendarWidget">
    <button class="calendar-widget-toggle" id="calendarWidgetToggle" type="button" aria-expanded="false" aria-controls="calendarWidgetPanel" title="Click to open; hold and drag to move">
        <i class="fas fa-calendar-days me-2" aria-hidden="true"></i>Calendar
    </button>
    <section class="calendar-widget-panel" id="calendarWidgetPanel" aria-labelledby="calendarWidgetTitle" hidden>
        <header class="calendar-widget-header">
            <h2 id="calendarWidgetTitle" title="Hold and drag to move the calendar">Quick Calendar</h2>
            <div class="calendar-widget-month">
                <button class="calendar-widget-icon-button" id="calendarWidgetPrevious" type="button" aria-label="Previous month" title="Previous month">
                    <i class="fas fa-chevron-left" aria-hidden="true"></i>
                </button>
                <span class="calendar-widget-month-label" id="calendarWidgetMonth" aria-live="polite"></span>
                <button class="calendar-widget-icon-button" id="calendarWidgetNext" type="button" aria-label="Next month" title="Next month">
                    <i class="fas fa-chevron-right" aria-hidden="true"></i>
                </button>
                <button class="calendar-widget-icon-button" id="calendarWidgetClose" type="button" aria-label="Close calendar" title="Close calendar">
                    <i class="fas fa-times" aria-hidden="true"></i>
                </button>
            </div>
        </header>
        <div class="calendar-widget-body">
            <div class="calendar-widget-grid" id="calendarWidgetGrid" role="grid" aria-label="Monthly calendar">
                <span class="calendar-widget-weekday" role="columnheader">Su</span>
                <span class="calendar-widget-weekday" role="columnheader">Mo</span>
                <span class="calendar-widget-weekday" role="columnheader">Tu</span>
                <span class="calendar-widget-weekday" role="columnheader">We</span>
                <span class="calendar-widget-weekday" role="columnheader">Th</span>
                <span class="calendar-widget-weekday" role="columnheader">Fr</span>
                <span class="calendar-widget-weekday" role="columnheader">Sa</span>
            </div>
            <div class="calendar-widget-legend" aria-label="Calendar event types">
                <span class="calendar-widget-legend-item"><i class="calendar-widget-dot type-activity" aria-hidden="true"></i>Activity</span>
                <span class="calendar-widget-legend-item"><i class="calendar-widget-dot type-holiday" aria-hidden="true"></i>Holiday</span>
                <span class="calendar-widget-legend-item"><i class="calendar-widget-dot type-suspension" aria-hidden="true"></i>Suspension</span>
                <span class="calendar-widget-legend-item"><i class="calendar-widget-dot type-leave" aria-hidden="true"></i>Leave</span>
                <span class="calendar-widget-legend-item"><i class="calendar-widget-dot type-schedule" aria-hidden="true"></i>Schedule</span>
            </div>
            <div class="calendar-widget-events" id="calendarWidgetEvents" aria-live="polite"></div>
            <div class="calendar-widget-footer">
                <a href="<?php echo e(route('calendar.calendar')); ?>">Open full calendar <i class="fas fa-arrow-right ms-1" aria-hidden="true"></i></a>
            </div>
        </div>
    </section>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
    (() => {
        const toggle = document.getElementById('calendarWidgetToggle');
        const panel = document.getElementById('calendarWidgetPanel');
        const widget = document.getElementById('calendarWidget');
        const grid = document.getElementById('calendarWidgetGrid');
        const monthLabel = document.getElementById('calendarWidgetMonth');
        const eventRegion = document.getElementById('calendarWidgetEvents');
        if (!toggle || !panel || !widget || !grid || !monthLabel || !eventRegion) return;

        const today = new Date();
        const state = {
            month: new Date(today.getFullYear(), today.getMonth(), 1),
            selected: formatDate(today),
            events: [],
            loadedMonth: null,
        };
        const endpoint = <?php echo json_encode(route('calendar.calendar'), 15, 512) ?>;
        const positionStorageKey = 'mtcgs-calendar-widget-position';
        const monthFormatter = new Intl.DateTimeFormat(undefined, { month: 'long', year: 'numeric' });
        const dayFormatter = new Intl.DateTimeFormat(undefined, { weekday: 'long', month: 'long', day: 'numeric' });
        let dragState = null;
        let suppressToggleClick = false;

        function widgetBounds() {
            const rects = [widget.getBoundingClientRect()];
            if (!panel.hidden) rects.push(panel.getBoundingClientRect());
            return {
                left: Math.min(...rects.map((rect) => rect.left)),
                top: Math.min(...rects.map((rect) => rect.top)),
                right: Math.max(...rects.map((rect) => rect.right)),
                bottom: Math.max(...rects.map((rect) => rect.bottom)),
            };
        }

        function positionPanel() {
            panel.classList.remove('is-below');
            if (panel.hidden) return;

            const widgetRect = widget.getBoundingClientRect();
            const panelHeight = panel.getBoundingClientRect().height;
            const spaceAbove = widgetRect.top - panelHeight - 12;
            const spaceBelow = window.innerHeight - widgetRect.bottom - panelHeight - 12;
            if (spaceAbove < 8 && spaceBelow > spaceAbove) panel.classList.add('is-below');
        }

        function setWidgetPosition(left, top, persist = false) {
            widget.style.left = `${left}px`;
            widget.style.top = `${top}px`;
            widget.style.right = 'auto';
            widget.style.bottom = 'auto';
            positionPanel();

            let bounds = widgetBounds();
            const shiftX = Math.max(8 - bounds.left, Math.min(0, window.innerWidth - 8 - bounds.right));
            const shiftY = Math.max(8 - bounds.top, Math.min(0, window.innerHeight - 8 - bounds.bottom));
            left += shiftX;
            top += shiftY;
            widget.style.left = `${left}px`;
            widget.style.top = `${top}px`;
            positionPanel();

            if (persist) {
                try {
                    localStorage.setItem(positionStorageKey, JSON.stringify({ left, top }));
                } catch (error) {
                    // Keep the widget draggable when browser storage is unavailable.
                }
            }
        }

        function restoreWidgetPosition() {
            try {
                const savedPosition = JSON.parse(localStorage.getItem(positionStorageKey) || 'null');
                if (Number.isFinite(savedPosition?.left) && Number.isFinite(savedPosition?.top)) {
                    setWidgetPosition(savedPosition.left, savedPosition.top);
                }
            } catch (error) {
                // Use the default lower-right position when saved data is unavailable.
            }
        }

        function beginDrag(event) {
            if (event.button !== 0) return;
            const rect = widget.getBoundingClientRect();
            dragState = {
                pointerId: event.pointerId,
                handle: event.currentTarget,
                startX: event.clientX,
                startY: event.clientY,
                left: rect.left,
                top: rect.top,
                moved: false,
            };
            event.currentTarget.setPointerCapture(event.pointerId);
        }

        function moveDrag(event) {
            if (!dragState || event.pointerId !== dragState.pointerId) return;
            const deltaX = event.clientX - dragState.startX;
            const deltaY = event.clientY - dragState.startY;
            if (!dragState.moved && Math.hypot(deltaX, deltaY) < 5) return;

            dragState.moved = true;
            widget.classList.add('is-dragging');
            event.preventDefault();
            setWidgetPosition(dragState.left + deltaX, dragState.top + deltaY);
        }

        function endDrag(event) {
            if (!dragState || event.pointerId !== dragState.pointerId) return;
            const { handle, moved } = dragState;
            if (handle.hasPointerCapture(event.pointerId)) handle.releasePointerCapture(event.pointerId);
            dragState = null;
            widget.classList.remove('is-dragging');

            if (moved) {
                const rect = widget.getBoundingClientRect();
                setWidgetPosition(rect.left, rect.top, true);
                if (handle === toggle) {
                    suppressToggleClick = true;
                    window.setTimeout(() => { suppressToggleClick = false; }, 0);
                }
            }
        }

        [toggle, document.getElementById('calendarWidgetTitle')].forEach((handle) => {
            handle.addEventListener('pointerdown', beginDrag);
            handle.addEventListener('pointermove', moveDrag);
            handle.addEventListener('pointerup', endDrag);
            handle.addEventListener('pointercancel', endDrag);
        });

        restoreWidgetPosition();
        window.addEventListener('resize', () => {
            const rect = widget.getBoundingClientRect();
            setWidgetPosition(rect.left, rect.top);
        });

        function formatDate(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }

        function eventsForDate(date) {
            return state.events.filter((event) => event.start <= date && (event.end || event.start) >= date);
        }

        function renderEvents() {
            eventRegion.replaceChildren();
            const heading = document.createElement('h3');
            const selectedDate = new Date(`${state.selected}T00:00:00`);
            heading.textContent = dayFormatter.format(selectedDate);
            eventRegion.appendChild(heading);

            const events = eventsForDate(state.selected);
            if (!events.length) {
                const empty = document.createElement('p');
                empty.className = 'calendar-widget-empty mb-0';
                empty.textContent = 'No scheduled items for this date.';
                eventRegion.appendChild(empty);
                return;
            }

            events.forEach((event) => {
                const row = document.createElement('div');
                row.className = 'calendar-widget-event';
                const mark = document.createElement('span');
                mark.className = `calendar-widget-event-mark type-${event.type}`;
                mark.setAttribute('aria-hidden', 'true');
                const details = document.createElement('div');
                const title = document.createElement('div');
                title.className = 'calendar-widget-event-title';
                title.textContent = event.title;
                details.appendChild(title);
                if (event.time) {
                    const time = document.createElement('div');
                    time.className = 'calendar-widget-event-time';
                    time.textContent = event.time;
                    details.appendChild(time);
                }
                row.append(mark, details);
                eventRegion.appendChild(row);
            });
        }

        function renderGrid() {
            grid.querySelectorAll('.calendar-widget-day, .calendar-widget-empty-cell').forEach((cell) => cell.remove());
            monthLabel.textContent = monthFormatter.format(state.month);

            const year = state.month.getFullYear();
            const month = state.month.getMonth();
            const firstWeekday = new Date(year, month, 1).getDay();
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            for (let index = 0; index < firstWeekday; index += 1) {
                const spacer = document.createElement('span');
                spacer.className = 'calendar-widget-empty-cell';
                spacer.setAttribute('aria-hidden', 'true');
                grid.appendChild(spacer);
            }

            for (let day = 1; day <= daysInMonth; day += 1) {
                const date = formatDate(new Date(year, month, day));
                const events = eventsForDate(date);
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'calendar-widget-day';
                button.setAttribute('role', 'gridcell');
                button.setAttribute('aria-label', `${date}, ${events.length} scheduled item${events.length === 1 ? '' : 's'}`);
                if (date === formatDate(today)) button.classList.add('is-today');
                if (date === state.selected) button.classList.add('is-selected');

                const number = document.createElement('span');
                number.textContent = String(day);
                button.appendChild(number);
                const dots = document.createElement('span');
                dots.className = 'calendar-widget-dots';
                events.slice(0, 3).forEach((event) => {
                    const dot = document.createElement('span');
                    dot.className = `calendar-widget-dot type-${event.type}`;
                    dot.setAttribute('aria-hidden', 'true');
                    dots.appendChild(dot);
                });
                button.appendChild(dots);
                button.addEventListener('click', () => {
                    state.selected = date;
                    renderGrid();
                    renderEvents();
                });
                grid.appendChild(button);
            }
            renderEvents();
        }

        async function loadMonth() {
            const monthKey = `${state.month.getFullYear()}-${state.month.getMonth()}`;
            const monthStart = formatDate(state.month);
            const monthEnd = formatDate(new Date(state.month.getFullYear(), state.month.getMonth() + 1, 0));
            eventRegion.setAttribute('aria-busy', 'true');
            eventRegion.replaceChildren();
            const loadingMessage = document.createElement('p');
            loadingMessage.className = 'calendar-widget-empty mb-0';
            loadingMessage.textContent = 'Loading calendar...';
            eventRegion.appendChild(loadingMessage);
            try {
                const response = await fetch(`${endpoint}?start=${monthStart}&end=${monthEnd}`, {
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                });
                if (!response.ok) throw new Error('Calendar request failed');
                const payload = await response.json();
                state.events = Array.isArray(payload.events) ? payload.events : [];
                state.loadedMonth = monthKey;
                renderGrid();
            } catch (error) {
                eventRegion.replaceChildren();
                const message = document.createElement('p');
                message.className = 'calendar-widget-empty mb-0';
                message.textContent = 'Calendar items could not be loaded. Try again.';
                eventRegion.appendChild(message);
                state.loadedMonth = null;
            } finally {
                eventRegion.removeAttribute('aria-busy');
            }
        }

        function changeMonth(offset) {
            state.month = new Date(state.month.getFullYear(), state.month.getMonth() + offset, 1);
            state.selected = formatDate(state.month);
            renderGrid();
            const monthKey = `${state.month.getFullYear()}-${state.month.getMonth()}`;
            if (state.loadedMonth !== monthKey) loadMonth();
        }

        function closePanel(restoreFocus = true) {
            panel.hidden = true;
            toggle.setAttribute('aria-expanded', 'false');
            if (restoreFocus) toggle.focus();
        }

        toggle.addEventListener('click', () => {
            if (suppressToggleClick) return;
            const isOpening = panel.hidden;
            panel.hidden = !isOpening;
            toggle.setAttribute('aria-expanded', String(isOpening));
            if (isOpening) {
                positionPanel();
                const rect = widget.getBoundingClientRect();
                setWidgetPosition(rect.left, rect.top);
                renderGrid();
                const monthKey = `${state.month.getFullYear()}-${state.month.getMonth()}`;
                if (state.loadedMonth !== monthKey) loadMonth();
            }
        });
        document.getElementById('calendarWidgetPrevious').addEventListener('click', () => changeMonth(-1));
        document.getElementById('calendarWidgetNext').addEventListener('click', () => changeMonth(1));
        document.getElementById('calendarWidgetClose').addEventListener('click', closePanel);
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !panel.hidden) closePanel();
        });
        document.addEventListener('click', (event) => {
            if (!panel.hidden && !event.target.closest('#calendarWidget')) closePanel(false);
        });
    })();
</script>
<?php $__env->stopPush(); ?><?php /**PATH C:\xampp\htdocs\MTCGS-EMS-TEAM-ENEGMA-BREAKERS\resources\views/calendar/widget.blade.php ENDPATH**/ ?>