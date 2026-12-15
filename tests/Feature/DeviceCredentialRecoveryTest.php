<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Device;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DeviceCredentialRecoveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_device_registration_shows_the_official_school_name_for_the_selected_branch(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-SCHOOL-NAME',
            'branch_name' => 'Mother Theresa Colegio de Test',
            'address' => 'Test School Address',
        ]);
        $admin = User::create([
            'name' => 'School Name Admin',
            'email' => 'school.name.admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'super_admin',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.devices.create'))
            ->assertOk()
            ->assertSee('Name of School')
            ->assertSee('id="school_name"', false)
            ->assertSee('name="location" id="location" class="form-control" value="School"', false)
            ->assertSee('The browser cannot read the computer MAC address or scanner serial')
            ->assertSee('Generated automatically when no desktop app is detected')
            ->assertSee('Install discovery helper')
            ->assertSee('Retry reader detection')
            ->assertSee('scannerProfiles')
            ->assertSee('coordinates show this kiosk computer', false);

        $this->actingAs($admin)
            ->getJson(route('admin.devices.branches.show', $branch))
            ->assertOk()
            ->assertJsonPath('branch.branch_name', 'Mother Theresa Colegio de Test');
    }

    public function test_registering_a_device_for_a_new_branch_shows_its_unique_credential_once(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-NEW-DEVICE',
            'branch_name' => 'New Branch',
            'address' => 'New Branch Address',
        ]);
        $admin = User::create([
            'name' => 'New Branch Device Admin',
            'email' => 'new.branch.device.admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'super_admin',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.devices.store'), [
            'mac_address' => 'AA:BB:CC:DD:EE:81',
            'serial_number' => 'NEW-BRANCH-SCANNER-01',
            'laptop_mac_address' => 'NEW-BRANCH-DEVICE-01',
            'device_name' => 'New Branch Scanner',
            'device_type' => 'biometric_scanner',
            'branch_id' => $branch->id,
            'status' => 'active',
            'location_check_enabled' => true,
            'latitude' => 13.4316031,
            'longitude' => 123.5145408,
            'radius_meters' => 200,
        ]);

        $device = Device::where('serial_number', 'NEW-BRANCH-SCANNER-01')->firstOrFail();
        $this->assertSame($branch->id, $device->branch_id);
        $this->assertSame('AABBCCDDEE81', Device::normalizeMacAddress($device->mac_address));
        $this->assertTrue((bool) $device->api_secret);

        $response->assertRedirect(route('admin.devices.show', $device))
            ->assertSessionHas('new_device_credential', $device->api_secret);

        $this->actingAs($admin)
            ->get(route('admin.devices.show', $device))
            ->assertOk()
            ->assertSee('Save this device credential now.')
            ->assertSee('Download setup package')
            ->assertSee('mtcgs-biometric-device-setup')
            ->assertSee('ScannerSerialNumber')
            ->assertSee('windowsCredentialFile')
            ->assertSee($device->api_secret);

        $this->get(route('admin.devices.show', $device))
            ->assertOk()
            ->assertDontSee($device->api_secret);

        $this->actingAs($admin)
            ->get(route('admin.devices.edit', $device))
            ->assertOk()
            ->assertSee('name="branch_id" id="branch_id" class="form-select" required', false)
            ->assertSee('value="New Branch Address"', false)
            ->assertDontSee('San Nicolas, Iriga City, Camarines Sur')
            ->assertDontSee('13.433153')
            ->assertDontSee('123.411049');
    }

    public function test_local_discovery_matches_an_existing_registered_device_without_changing_its_id(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-DISCOVERY-MATCH',
            'branch_name' => 'Discovery Match Branch',
            'address' => 'Discovery Match Address',
        ]);
        $admin = User::create([
            'name' => 'Discovery Match Admin',
            'email' => 'discovery.match.admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'super_admin',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);
        $device = Device::create([
            'mac_address' => 'AA-BB-CC-DD-EE-91',
            'serial_number' => 'J62OE23640',
            'reader_id' => '70315bbe-3635-8b41-b4af-04a0bcd6e941',
            'laptop_mac_address' => 'REGISTERED-IRIGA-KIOSK',
            'api_secret' => str_repeat('discovery-match-', 4),
            'device_name' => 'Registered Iriga Kiosk',
            'device_type' => 'biometric_scanner',
            'branch_id' => $branch->id,
            'status' => 'active',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.devices.edit', $device))
            ->assertOk()
            ->assertSee('Retry reader detection')
            ->assertSee(route('admin.devices.discovery-match', $device), false);

        $this->actingAs($admin)
            ->postJson(route('admin.devices.discovery-match', $device), [
                'mac_address' => 'AA:BB:CC:DD:EE:91',
                'serial_number' => 'J62OE23640',
                'reader_id' => '70315BBE-3635-8B41-B4AF-04A0BCD6E941',
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('device.deviceIdentifier', 'REGISTERED-IRIGA-KIOSK')
            ->assertJsonMissingPath('device.api_secret');

        $this->actingAs($admin)
            ->postJson(route('admin.devices.discovery-match', $device), [
                'mac_address' => 'AA:BB:CC:DD:EE:92',
                'serial_number' => 'J62OE23640',
                'reader_id' => '70315bbe-3635-8b41-b4af-04a0bcd6e941',
            ])
            ->assertStatus(409)
            ->assertJsonPath('success', false);

        $this->assertSame('REGISTERED-IRIGA-KIOSK', $device->fresh()->laptop_mac_address);
    }

    public function test_device_registration_rejects_a_disabled_or_unconfigured_geofence(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-GPS-REQUIRED',
            'branch_name' => 'GPS Required Branch',
            'address' => 'GPS Required Address',
        ]);
        $admin = User::create([
            'name' => 'GPS Required Admin',
            'email' => 'gps.required.admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'super_admin',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.devices.create'))
            ->post(route('admin.devices.store'), [
                'mac_address' => 'AA:BB:CC:DD:EE:82',
                'serial_number' => 'GPS-REQUIRED-SCANNER-01',
                'laptop_mac_address' => 'GPS-REQUIRED-DEVICE-01',
                'device_name' => 'GPS Required Kiosk',
                'device_type' => 'biometric_scanner',
                'branch_id' => $branch->id,
                'status' => 'active',
                'location_check_enabled' => '0',
            ])
            ->assertSessionHasErrors(['location_check_enabled', 'latitude', 'longitude', 'radius_meters']);

        $this->assertDatabaseMissing('devices', ['serial_number' => 'GPS-REQUIRED-SCANNER-01']);

        $device = Device::create([
            'mac_address' => 'AA-BB-CC-DD-EE-83',
            'serial_number' => 'GPS-REQUIRED-EDIT-01',
            'api_secret' => str_repeat('gps-edit-', 8),
            'device_name' => 'GPS Required Edit Kiosk',
            'device_type' => 'biometric_scanner',
            'branch_id' => $branch->id,
            'status' => 'active',
            'location_check_enabled' => true,
            'latitude' => 13.4316031,
            'longitude' => 123.5145408,
            'radius_meters' => 200,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.devices.edit', $device))
            ->put(route('admin.devices.update', $device), [
                'mac_address' => 'AA:BB:CC:DD:EE:83',
                'serial_number' => $device->serial_number,
                'laptop_mac_address' => 'GPS-REQUIRED-DEVICE-EDIT-01',
                'device_name' => $device->device_name,
                'device_type' => $device->device_type,
                'branch_id' => $branch->id,
                'status' => 'active',
                'location_check_enabled' => '0',
            ])
            ->assertSessionHasErrors(['location_check_enabled', 'latitude', 'longitude', 'radius_meters']);

        $this->assertTrue($device->fresh()->location_check_enabled);
    }

    public function test_deleting_a_device_preserves_branch_fingerprint_templates(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-DEVICE-RESET',
            'branch_name' => 'Device Reset Branch',
            'address' => 'Device Reset Address',
        ]);
        $otherBranch = Branch::create([
            'branch_code' => 'BR-DEVICE-RESET-OTHER',
            'branch_name' => 'Other Branch',
            'address' => 'Other Branch Address',
        ]);
        $admin = User::create([
            'name' => 'Device Reset Admin',
            'email' => 'device.reset.admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'super_admin',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);
        $device = Device::create([
            'mac_address' => 'AA-BB-CC-DD-EE-32',
            'serial_number' => 'SERIAL-DEVICE-RESET',
            'api_secret' => str_repeat('device-reset-', 5),
            'device_name' => 'Device Reset Kiosk',
            'device_type' => 'biometric_scanner',
            'branch_id' => $branch->id,
            'status' => 'active',
        ]);

        $makeUser = function (string $suffix) use ($branch): User {
            return User::create([
                'name' => "Fingerprint {$suffix}",
                'email' => "fingerprint.{$suffix}@example.com",
                'password' => bcrypt('password'),
                'role' => 'employee',
                'branch_id' => $branch->id,
                'is_active' => true,
                'is_verified' => true,
                'id_verification_status' => 'approved',
            ]);
        };
        $now = now();

        DB::table('employee_profiles')->insert([
            'user_id' => $makeUser('employee')->id,
            'branch_id' => $branch->id,
            'employee_number' => 'RESET-EMPLOYEE',
            'first_name' => 'Employee',
            'last_name' => 'Fingerprint',
            'position' => 'Teacher',
            'date_hired' => $now->toDateString(),
            'fingerprint_template' => 'saved-template',
            'is_fingerprint_registered' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('admin_profiles')->insert([
            'user_id' => $makeUser('admin-profile')->id,
            'branch_id' => $branch->id,
            'employee_number' => 'RESET-ADMIN',
            'first_name' => 'Admin',
            'last_name' => 'Fingerprint',
            'fingerprint_template' => 'saved-template',
            'is_fingerprint_registered' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('finance_profiles')->insert([
            'user_id' => $makeUser('finance')->id,
            'branch_id' => $branch->id,
            'employee_number' => 'RESET-FINANCE',
            'first_name' => 'Finance',
            'last_name' => 'Fingerprint',
            'fingerprint_template' => 'saved-template',
            'is_fingerprint_registered' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('branch_heads')->insert([
            'user_id' => $makeUser('branch-head')->id,
            'branch_id' => $branch->id,
            'employee_number' => 'RESET-BRANCH-HEAD',
            'first_name' => 'Branch',
            'last_name' => 'Head',
            'fingerprint_template' => 'saved-template',
            'is_fingerprint_registered' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('employees')->insert([
            'user_id' => $makeUser('legacy-employee')->id,
            'branch_id' => $branch->id,
            'employee_number' => 'RESET-LEGACY',
            'first_name' => 'Legacy',
            'last_name' => 'Employee',
            'fingerprint_template' => 'saved-template',
            'is_fingerprint_registered' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        DB::table('employee_profiles')->insert([
            'user_id' => $makeUser('other-branch')->id,
            'branch_id' => $otherBranch->id,
            'employee_number' => 'OTHER-BRANCH-EMPLOYEE',
            'first_name' => 'Other',
            'last_name' => 'Branch',
            'position' => 'Teacher',
            'date_hired' => $now->toDateString(),
            'fingerprint_template' => 'keep-this-template',
            'is_fingerprint_registered' => true,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.devices.index'))
            ->assertOk()
            ->assertSee('Saved fingerprint templates for')
            ->assertDontSee('permanently cleared');

        $this->actingAs($admin)
            ->deleteJson(route('admin.devices.destroy', $device))
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('fingerprint_profiles_preserved', 5);

        $this->assertDatabaseMissing('devices', ['id' => $device->id]);
        foreach (['employee_profiles', 'admin_profiles', 'finance_profiles', 'branch_heads', 'employees'] as $table) {
            $this->assertDatabaseHas($table, [
                'branch_id' => $branch->id,
                'fingerprint_template' => 'saved-template',
                'is_fingerprint_registered' => true,
            ]);
        }
        $this->assertDatabaseHas('employee_profiles', [
            'branch_id' => $otherBranch->id,
            'fingerprint_template' => 'keep-this-template',
            'is_fingerprint_registered' => true,
        ]);
    }

    public function test_device_details_can_recover_when_stored_credential_cannot_be_decrypted(): void
    {
        $branch = Branch::create([
            'branch_code' => 'BR-CREDENTIAL-RECOVERY',
            'branch_name' => 'Credential Recovery Branch',
            'address' => 'Credential Recovery Address',
        ]);
        $admin = User::create([
            'name' => 'Credential Recovery Admin',
            'email' => 'credential.recovery.admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'admin_type' => 'super_admin',
            'branch_id' => $branch->id,
            'is_active' => true,
            'is_verified' => true,
            'id_verification_status' => 'approved',
        ]);
        $device = Device::create([
            'mac_address' => 'AA-BB-CC-DD-EE-76',
            'serial_number' => 'SERIAL-CREDENTIAL-RECOVERY',
            'api_secret' => str_repeat('valid-secret-', 5),
            'device_name' => 'Credential Recovery Scanner',
            'device_type' => 'biometric_scanner',
            'branch_id' => $branch->id,
            'status' => 'active',
        ]);

        DB::table('devices')
            ->where('id', $device->id)
            ->update(['api_secret' => 'unreadable-legacy-ciphertext']);

        $this->actingAs($admin)
            ->get(route('admin.devices.show', $device))
            ->assertOk()
            ->assertSee('Cannot be decrypted')
            ->assertSee('Generate a new credential')
            ->assertSee('Rotate Credential');

        $rotation = $this->postJson(route('admin.devices.credential.rotate', $device))
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['credential']);

        $newCredential = $rotation->json('credential');
        $this->assertSame($newCredential, $device->fresh()->api_secret);

        $this->get(route('admin.devices.show', $device))
            ->assertOk()
            ->assertSee('Provisioned')
            ->assertDontSee('Cannot be decrypted');
    }
}
