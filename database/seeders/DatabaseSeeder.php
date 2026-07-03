<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\IsoControl;
use App\Models\Policy;
use App\Models\Risk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $demo = User::firstOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Afrin Sinthya',
                'password' => Hash::make('password'),
                'role' => 'Admin',
            ]
        );

        $this->seedControls();
        $this->seedPolicies();
        $this->seedRisks();
        $this->seedActivities($demo->name);
    }

    private function seedControls(): void
    {
        $themes = require database_path('data/iso27001_annex_a.php');

        // Deterministic but varied statuses so the dashboard has a realistic mix.
        $statusFor = function (string $code): string {
            $n = (int) str_replace('.', '', $code);

            return match (true) {
                in_array($code, ['5.5', '7.12'], true) => 'not_applicable',
                $n % 7 === 0 => 'not_started',
                $n % 3 === 0 => 'in_progress',
                default => 'implemented',
            };
        };

        $owners = ['Security Team', 'IT Operations', 'HR', 'Facilities', 'Engineering', 'CISO Office'];

        foreach ($themes as $theme => $controls) {
            foreach ($controls as $i => [$code, $name]) {
                IsoControl::updateOrCreate(
                    ['code' => $code],
                    [
                        'name' => $name,
                        'theme' => $theme,
                        'status' => $statusFor($code),
                        'owner' => $owners[$i % count($owners)],
                    ]
                );
            }
        }
    }

    private function seedPolicies(): void
    {
        $policies = [
            ['ISP-001', 'Information Security Policy', 'active', 'CISO Office', '+10 months'],
            ['ACP-002', 'Access Control Policy', 'active', 'IT Operations', '+8 months'],
            ['DAT-003', 'Data Privacy & Protection Policy', 'active', 'Legal', '+11 months'],
            ['SEC-004', 'Security Awareness & Training Policy', 'draft', 'HR', '+2 months'],
            ['IRP-005', 'Incident Response Plan', 'under_review', 'Security Team', '+1 month'],
            ['BCP-006', 'Business Continuity Plan', 'active', 'CISO Office', '+9 months'],
            ['VMP-007', 'Vulnerability Management Policy', 'active', 'Security Team', '+7 months'],
            ['SUP-008', 'Supplier Security Policy', 'draft', 'Procurement', '+3 months'],
        ];

        foreach ($policies as [$code, $name, $status, $owner, $due]) {
            Policy::updateOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'status' => $status,
                    'owner' => $owner,
                    'review_due_at' => now()->modify($due),
                ]
            );
        }
    }

    private function seedRisks(): void
    {
        $risks = [
            ['Phishing attack against staff credentials', 'high', 4, 4, 'mitigating', 'Security Team', '6.3'],
            ['Unpatched vulnerabilities on public servers', 'critical', 4, 5, 'open', 'IT Operations', '8.8'],
            ['Third-party vendor data breach', 'high', 3, 5, 'mitigating', 'Procurement', '5.19'],
            ['Loss of laptop with unencrypted data', 'medium', 3, 3, 'mitigating', 'IT Operations', '8.1'],
            ['Insider misuse of privileged access', 'high', 2, 5, 'open', 'CISO Office', '8.2'],
            ['Ransomware infection via email attachment', 'critical', 3, 5, 'mitigating', 'Security Team', '8.7'],
            ['Backup restoration failure', 'medium', 2, 4, 'open', 'IT Operations', '8.13'],
            ['Cloud service misconfiguration exposure', 'high', 3, 4, 'open', 'Engineering', '5.23'],
            ['Physical intrusion into server room', 'low', 1, 4, 'accepted', 'Facilities', '7.2'],
            ['Non-compliance with data retention laws', 'medium', 2, 4, 'mitigating', 'Legal', '5.31'],
            ['DDoS attack on customer portal', 'medium', 3, 3, 'closed', 'Engineering', '8.6'],
            ['Ex-employee accounts left active', 'high', 3, 4, 'closed', 'HR', '5.18'],
        ];

        foreach ($risks as [$title, $severity, $likelihood, $impact, $status, $owner, $control]) {
            Risk::updateOrCreate(
                ['title' => $title],
                [
                    'severity' => $severity,
                    'likelihood' => $likelihood,
                    'impact' => $impact,
                    'status' => $status,
                    'owner' => $owner,
                    'control_code' => $control,
                ]
            );
        }
    }

    private function seedActivities(string $actor): void
    {
        if (Activity::count() > 0) {
            return;
        }

        $events = [
            ['Control updated', 'A.8.13 Information backup', 'completed', '-2 minutes'],
            ['Evidence uploaded', 'A.8.15 Logging — SIEM export Q2', 'completed', '-5 minutes'],
            ['Risk registered', 'Cloud service misconfiguration exposure', 'open', '-12 minutes'],
            ['Policy review started', 'Incident Response Plan (IRP-005)', 'attention', '-25 minutes'],
            ['Access review completed', 'A.5.18 Access rights — Q2 recertification', 'completed', '-1 hour'],
            ['Vulnerability scan finished', 'A.8.8 — 3 high findings', 'attention', '-2 hours'],
            ['Training assigned', 'Security awareness — all staff', 'open', '-4 hours'],
            ['Control updated', 'A.6.7 Remote working', 'completed', '-6 hours'],
            ['Supplier assessment sent', 'A.5.19 — CloudHost Ltd.', 'open', '-1 day'],
            ['Internal audit scheduled', 'ISMS scope — August window', 'completed', '-1 day'],
            ['Backup restore test passed', 'A.8.13 — RTO 45 min', 'completed', '-2 days'],
            ['Policy approved', 'Vulnerability Management Policy (VMP-007)', 'completed', '-2 days'],
            ['Incident closed', 'Phishing email reported by staff', 'completed', '-3 days'],
            ['Nonconformity raised', 'A.7.7 Clear desk — spot check failed', 'attention', '-3 days'],
            ['Management review held', 'ISMS quarterly review minutes filed', 'completed', '-4 days'],
        ];

        foreach ($events as [$event, $subject, $status, $when]) {
            $activity = Activity::create([
                'event' => $event,
                'subject' => $subject,
                'status' => $status,
                'actor' => $actor,
            ]);
            $activity->timestamps = false;
            $activity->forceFill([
                'created_at' => now()->modify($when),
                'updated_at' => now()->modify($when),
            ])->save();
        }
    }
}
