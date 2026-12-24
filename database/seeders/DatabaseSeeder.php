<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\BudgetPlan;
use App\Models\ComplianceAudit;
use App\Models\CriticalIncident;
use App\Models\IncidentMessage;
use App\Models\ItOtAsset;
use App\Models\RfcRequest;
use App\Models\RiskAssessment;
use App\Models\SlaLog;
use App\Models\SopDocument;
use App\Models\SopRevision;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $head = User::create([
            'employee_id' => 'ST-IT-2026',
            'name' => 'Ridho',
            'email' => 'head.it@seatrium.co.id',
            'password' => Hash::make('password123'),
            'role' => 'head_of_it',
            'department' => 'IT Operations & Governance',
        ]);

        $engineer = User::create([
            'employee_id' => 'ST-ENG-104',
            'name' => 'Hasbi',
            'email' => 'engineer@seatrium.co.id',
            'password' => Hash::make('password123'),
            'role' => 'technical_team',
            'department' => 'OT & Network Engineering',
        ]);

        $vp = User::create([
            'employee_id' => 'ST-EXEC-01',
            'name' => 'Abiel',
            'email' => 'vp.yard@seatrium.co.id',
            'password' => Hash::make('password123'),
            'role' => 'vp_gm_yard',
            'department' => 'Executive Yard Management',
        ]);

        $evp = User::create([
            'employee_id' => 'ST-HQ-001',
            'name' => 'Dimas',
            'email' => 'evp.cyber@seatrium.co.id',
            'password' => Hash::make('password123'),
            'role' => 'evp_cyber_hq',
            'department' => 'HQ Cyber IT & OT',
        ]);

        $this->seedSopDocuments($head, $vp, $evp);
        $assets = $this->seedAssets();
        $this->seedBudgets($assets, $engineer, $vp);
        $this->seedRfcs($engineer, $head);
        $this->seedSlaLogs($head);
        $this->seedRisks($assets);
        $this->seedAudits($head);
        $this->seedIncidents($engineer, $head);
        $this->seedAuditLogs($head);
    }

    private function seedSopDocuments(User $head, User $vp, User $evp): void
    {
        $sops = [
            [
                'sop_code' => 'SOP-MGT-IT-01',
                'title' => 'Perencanaan Strategis, Aset & Anggaran IT/OT',
                'cobit_domain' => 'APO',
                'cobit_processes' => 'APO02, APO06',
                'external_standards' => 'ITIL 4, SNI ISO 9001:2015, IEC 62443',
                'objective' => 'Menjamin perencanaan strategis, pengelolaan siklus hidup aset, serta perencanaan anggaran CAPEX/OPEX IT/OT yang selaras dengan kebutuhan operasional galangan dan prinsip tata kelola.',
                'steps' => [
                    'Inventarisasi dan klasifikasi seluruh aset IT/OT ke dalam Zona IT dan Zona OT.',
                    'Penetapan tingkat kritikalitas aset termasuk kategori Infrastruktur Informasi Vital (IIV).',
                    'Pemantauan siklus hidup aset dan deteksi dini aset yang mendekati End-of-Life.',
                    'Penyusunan usulan anggaran CAPEX/OPEX dengan justifikasi bisnis dan peringkat prioritas.',
                    'Review dan persetujuan anggaran oleh VP/GM Yard atau Head of IT.',
                    'Reprioritisasi anggaran ke arah redundansi jaringan produksi dan Disaster Recovery Center (DRC).',
                ],
                'status' => 'Effective',
            ],
            [
                'sop_code' => 'SOP-MGT-IT-02',
                'title' => 'Otorisasi Manajemen Perubahan (RFC)',
                'cobit_domain' => 'BAI',
                'cobit_processes' => 'BAI06',
                'external_standards' => 'ITIL 4 Change Enablement, IEC 62443',
                'objective' => 'Mengendalikan setiap perubahan pada sistem IT/OT melalui Request for Change (RFC) yang memenuhi aturan lead time H-3 dan rollback maksimal 30 menit untuk meminimalkan gangguan produksi galangan.',
                'steps' => [
                    'Pengajuan RFC oleh tim teknis dengan deskripsi perubahan dan dampak operasional.',
                    'Penetapan zona terdampak (Zona IT, Zona OT, atau Hybrid IT/OT) dan tingkat risiko.',
                    'Validasi otomatis lead time H-3 dan durasi rollback (maksimal 30 menit).',
                    'Penetapan jendela pemeliharaan (maintenance window) untuk perubahan berisiko tinggi.',
                    'Otorisasi akhir oleh Head of IT atau pengembalian untuk revisi.',
                    'Eksekusi perubahan dan pencatatan hasil pada audit trail.',
                ],
                'status' => 'Effective',
            ],
            [
                'sop_code' => 'SOP-MGT-IT-03',
                'title' => 'Pengawasan Kinerja Operasional & Evaluasi SLA',
                'cobit_domain' => 'MEA',
                'cobit_processes' => 'MEA01',
                'external_standards' => 'ITIL 4 Service Level Management',
                'objective' => 'Memantau dan mengevaluasi kinerja operasional IT/OT secara mingguan terhadap ambang batas SLA wajib (uptime >= 99.9%, respons P1 < 15 menit, keberhasilan backup 100%).',
                'steps' => [
                    'Pengumpulan metrik kinerja mingguan (uptime, respons P1, backup, tiket).',
                    'Validasi setiap metrik terhadap ambang batas SLA yang ditetapkan.',
                    'Penetapan status keseluruhan MEMENUHI SLA atau BREACH SLA.',
                    'Pencatatan catatan coaching dan beban kerja personel.',
                    'Pelaporan tren kinerja kepada manajemen untuk tindak lanjut.',
                ],
                'status' => 'Effective',
            ],
            [
                'sop_code' => 'SOP-MGT-IT-04',
                'title' => 'Manajemen Risiko Siber & Kepatuhan Maritim',
                'cobit_domain' => 'APO',
                'cobit_processes' => 'APO12, MEA03',
                'external_standards' => 'IEC 62443, SNI ISO/IEC 27001:2022, IMO MSC-FAL.1/Circ.3, UU No. 27/2022 (UU PDP)',
                'objective' => 'Mengelola risiko siber pada zona IT/OT serta memastikan kepatuhan maritim dan keamanan industri melalui penilaian risiko berkelanjutan dan drill DRP serta audit SoD 6 bulanan.',
                'steps' => [
                    'Identifikasi ancaman siber pada aset zona IT dan zona OT.',
                    'Penilaian likelihood dan impact untuk menghitung skor risiko otomatis.',
                    'Penetapan rencana mitigasi dan referensi standar kepatuhan.',
                    'Pelaksanaan drill pemulihan bencana (DRP) setiap 6 bulan.',
                    'Pelaksanaan audit pemisahan tugas (SoD) ERP/OT setiap 6 bulan.',
                    'Pemantauan status kepatuhan dan tindak lanjut temuan audit.',
                ],
                'status' => 'Reviewed',
            ],
            [
                'sop_code' => 'SOP-MGT-IT-05',
                'title' => 'Pelaporan Eksekutif & Eskalasi Insiden Kritis',
                'cobit_domain' => 'EDM',
                'cobit_processes' => 'EDM01',
                'external_standards' => 'Peraturan BSSN No. 8/2020 & 10/2020, PP No. 71/2019',
                'objective' => 'Memastikan pelaporan dan eskalasi insiden kritis (P1/P2/P3) kepada VP/GM Yard dan HQ Cybersecurity dalam batas waktu 24 jam sesuai mekanisme CSIRT nasional.',
                'steps' => [
                    'Deteksi dan klasifikasi insiden kritis berdasarkan kategori dan severity BSSN.',
                    'Pembuatan flash report dengan kronologi dan tindakan segera.',
                    'Pemantauan batas waktu eskalasi 24 jam secara real-time.',
                    'Eskalasi flash report ke VP/GM Yard dan HQ Cybersecurity.',
                    'Koordinasi war-room melalui live chat untuk penanganan insiden.',
                    'Penutupan insiden dan dokumentasi pada audit trail.',
                ],
                'status' => 'Draft',
            ],
        ];

        foreach ($sops as $sop) {
            $doc = SopDocument::create([
                'sop_code' => $sop['sop_code'],
                'doc_number' => 'MGT-SOP/IT-OT/STM-BTM/XI/2026',
                'title' => $sop['title'],
                'cobit_domain' => $sop['cobit_domain'],
                'cobit_processes' => $sop['cobit_processes'],
                'external_standards' => $sop['external_standards'],
                'objective' => $sop['objective'],
                'operational_steps' => $sop['steps'],
                'version' => '1.0',
                'effective_date' => '2026-11-11',
                'created_by_id' => $head->id,
                'reviewed_by_id' => $sop['status'] !== 'Draft' ? $vp->id : null,
                'reviewed_at' => $sop['status'] !== 'Draft' ? Carbon::parse('2026-11-10 09:00:00') : null,
                'approved_by_id' => $sop['status'] === 'Effective' ? $evp->id : null,
                'approved_at' => $sop['status'] === 'Effective' ? Carbon::parse('2026-11-11 10:00:00') : null,
                'status' => $sop['status'],
            ]);

            SopRevision::create([
                'sop_document_id' => $doc->id,
                'version_number' => '1.0',
                'change_summary' => 'Dokumen awal diterbitkan sesuai Buku Tata Kelola dan SOP Manajerial IT/OT.',
                'revised_by_id' => $head->id,
                'revision_date' => '2026-11-11',
            ]);
        }
    }

    private function seedAssets(): array
    {
        $data = [
            ['AST-IT-001', 'Core Switch Yard A', 'Zona_IT', 'Core Network', 'Gedung IT — Yard', 'Vital_IIV', 2021, '2029-01-15', 850000000],
            ['AST-IT-002', 'SAP ERP Production Server', 'Zona_IT', 'Server/ERP', 'Data Center Yard', 'Vital_IIV', 2018, '2027-06-30', 1200000000],
            ['AST-IT-003', 'Firewall Perimeter NGFW', 'Zona_IT', 'Core Network', 'Data Center Yard', 'Vital_IIV', 2018, '2025-12-31', 600000000],
            ['AST-IT-004', 'Yard Wi-Fi Controller', 'Zona_IT', 'Yard Wi-Fi/Fiber', 'Area Produksi', 'High', 2022, '2028-03-01', 350000000],
            ['AST-OT-001', 'PLC Crane Dermaga 2', 'Zona_OT', 'SCADA/PLC Kran', 'Dermaga 2', 'Vital_IIV', 2016, '2025-05-15', 950000000],
            ['AST-OT-002', 'CNC Plate Cutting OT Controller', 'Zona_OT', 'Mesin Pemotong Plat', 'Bengkel Fabrikasi', 'High', 2017, '2027-04-30', 780000000],
            ['AST-OT-003', 'Sensor IoT Galangan (K3)', 'Zona_OT', 'Sensor IoT Galangan', 'Area Galangan', 'Medium', 2023, '2029-08-01', 220000000],
            ['AST-OT-004', 'SCADA Server Fasilitas', 'Zona_OT', 'SCADA/PLC Kran', 'Ruang Kontrol OT', 'High', 2019, '2028-09-01', 720000000],
        ];

        $assets = [];
        foreach ($data as [$code, $name, $zone, $category, $location, $criticality, $year, $eol, $cost]) {
            $assets[$code] = ItOtAsset::create([
                'asset_code' => $code,
                'asset_name' => $name,
                'zone' => $zone,
                'category' => $category,
                'location' => $location,
                'criticality' => $criticality,
                'purchase_year' => $year,
                'eol_date' => $eol,
                'lifecycle_status' => $this->lifecycleFor($eol),
                'estimated_replacement_cost' => $cost,
            ]);
        }

        return $assets;
    }

    private function seedBudgets(array $assets, User $engineer, User $vp): void
    {
        $data = [
            ['BUD-2026-001', 2026, 'AST-IT-002', 'Refresh SAP ERP Server & Storage', 'CAPEX', 2, 'Server ERP produksi mendekati End-of-Life dan memerlukan penggantian untuk menjaga kontinuitas operasional.', 1250000000, 1250000000, 'Approved'],
            ['BUD-2026-002', 2026, 'AST-OT-001', 'Modernisasi PLC Crane Dermaga 2', 'CAPEX', 3, 'PLC crane telah melewati masa pakai dan rawan kegagalan produksi.', 950000000, 800000000, 'Approved'],
            ['BUD-2026-003', 2026, 'AST-IT-003', 'Redundansi Jaringan Produksi & DRC', 'CAPEX', 1, 'Peningkatan redundansi jaringan produksi dan Disaster Recovery Center untuk ketahanan siber.', 600000000, null, 'Reprioritized'],
            ['BUD-2026-004', 2026, null, 'Lisensi & Maintenance Software Tahunan', 'OPEX', 4, 'Perpanjangan lisensi perangkat lunak ERP, antivirus, dan maintenance tahunan.', 450000000, null, 'Draft'],
        ];

        foreach ($data as [$code, $year, $assetCode, $program, $type, $prio, $just, $req, $appr, $status]) {
            BudgetPlan::create([
                'budget_code' => $code,
                'fiscal_year' => $year,
                'asset_id' => $assetCode ? $assets[$assetCode]->id : null,
                'program_name' => $program,
                'budget_type' => $type,
                'priority_rank' => $prio,
                'justification' => $just,
                'requested_amount' => $req,
                'approved_amount' => $appr,
                'status' => $status,
                'submitted_by_id' => $engineer->id,
                'approved_by_id' => $appr ? $vp->id : null,
            ]);
        }
    }

    private function seedRfcs(User $engineer, User $head): void
    {
        $data = [
            ['RFC-2026-001', 'Upgrade Firmware Firewall Perimeter', 'Zona_IT', 'Medium', '2026-12-01', '2026-12-08', 15, 'Pending_Review', null, null, null],
            ['RFC-2026-002', 'Patch Kritis Server SAP ERP', 'Hybrid_IT_OT', 'High', '2026-12-20', '2026-12-21', 20, 'Pending_Review', 'Sabtu 22:00 - 24:00 WIB', null, null],
            ['RFC-2026-003', 'Migrasi SCADA Server Fasilitas', 'Zona_OT', 'High', '2026-12-10', '2026-12-17', 45, 'Pending_Review', 'Minggu 00:00 - 03:00 WIB', null, null],
            ['RFC-2026-004', 'Perpanjangan VLAN Jaringan Produksi', 'Zona_IT', 'Low', '2026-11-20', '2026-11-27', 10, 'Approved', null, $head->id, '2026-11-23 10:00:00'],
        ];

        foreach ($data as [$num, $title, $zone, $risk, $sub, $plan, $rollback, $status, $window, $approver, $approvedAt]) {
            $lead = (int) Carbon::parse($sub)->diffInDays(Carbon::parse($plan), false);

            RfcRequest::create([
                'rfc_number' => $num,
                'title' => $title,
                'system_zone' => $zone,
                'description' => 'Perubahan terencana pada '.$title.' sesuai SOP-MGT-IT-02.',
                'yard_operational_impact' => $risk === 'High' ? 'Potensi gangguan produksi galangan selama jendela pemeliharaan.' : 'Dampak operasional terkendali dalam jendela pemeliharaan.',
                'risk_level' => $risk,
                'submission_date' => $sub,
                'planned_execution_date' => $plan,
                'lead_time_days' => $lead,
                'is_h3_compliant' => $lead >= 3,
                'rollback_plan' => 'Kembalikan konfigurasi ke snapshot terakhir dan verifikasi layanan pulih.',
                'rollback_duration_minutes' => $rollback,
                'is_rollback_valid' => $rollback <= 30,
                'maintenance_window' => $window,
                'status' => $status,
                'requested_by_id' => $engineer->id,
                'approved_by_id' => $approver,
                'approved_at' => $approvedAt,
            ]);
        }
    }

    private function seedSlaLogs(User $head): void
    {
        $weeks = [
            ['Week 44', '2026-11-04', 99.950, 8, 100, 120, 118],
            ['Week 45', '2026-11-11', 99.910, 12, 100, 132, 129],
            ['Week 46', '2026-11-18', 99.870, 16, 100, 141, 135],
            ['Week 47', '2026-11-25', 99.940, 7, 100, 118, 116],
            ['Week 48', '2026-12-02', 99.920, 10, 100, 125, 122],
            ['Week 49', '2026-12-09', 99.960, 6, 100, 108, 107],
        ];

        foreach ($weeks as [$week, $date, $uptime, $p1, $backup, $total, $resolved]) {
            $uptimeOk = $uptime >= 99.9;
            $responseOk = $p1 < 15;
            $backupOk = $backup == 100;

            SlaLog::create([
                'evaluation_week' => $week,
                'evaluation_date' => $date,
                'uptime_percentage' => $uptime,
                'p1_response_minutes' => $p1,
                'backup_success_percentage' => $backup,
                'total_tickets' => $total,
                'resolved_tickets' => $resolved,
                'is_uptime_compliant' => $uptimeOk,
                'is_response_compliant' => $responseOk,
                'is_backup_compliant' => $backupOk,
                'overall_status' => ($uptimeOk && $responseOk && $backupOk) ? 'Compliant' : 'Breach',
                'personnel_evaluation_notes' => ($uptimeOk && $responseOk && $backupOk) ? 'Kinerja tim memenuhi target SLA.' : 'Perlu peningkatan respons P1 dan koordinasi tim shift.',
                'evaluated_by_id' => $head->id,
            ]);
        }
    }

    private function seedRisks(array $assets): void
    {
        $data = [
            ['RSK-2026-001', 'AST-OT-001', 'Zona_OT', 'Ransomware menyusup ke jaringan SCADA melalui media penyimpanan eksternal (USB).', 4, 5, 'IEC 62443', 'Segmentasi zona OT, whitelist aplikasi, dan disable port USB pada kontroler.', 'Open'],
            ['RSK-2026-002', 'AST-IT-002', 'Zona_IT', 'Kebocoran data karyawan akibat akses tidak sah pada sistem ERP.', 3, 4, 'UU PDP', 'Penerapan RBAC ketat, enkripsi data, dan pemantauan akses.', 'Monitoring'],
            ['RSK-2026-003', 'AST-IT-003', 'Zona_IT', 'Kegagalan perimeter keamanan karena firewall telah End-of-Life.', 4, 3, 'SNI ISO 27001', 'Penggantian firewall NGFW dan segmentasi jaringan.', 'Open'],
            ['RSK-2026-004', 'AST-OT-003', 'Zona_OT', 'Gangguan konektivitas jaringan kapal (maritim) melalui akses tidak sah ke sensor IoT.', 2, 3, 'IMO MSC-FAL.1/Circ.3', 'Patching berkala dan network access control pada sensor.', 'Mitigated'],
        ];

        foreach ($data as [$code, $assetCode, $zone, $threat, $likelihood, $impact, $standard, $mitigation, $status]) {
            $score = $likelihood * $impact;

            RiskAssessment::create([
                'risk_code' => $code,
                'asset_id' => $assets[$assetCode]->id,
                'zone' => $zone,
                'threat_description' => $threat,
                'likelihood' => $likelihood,
                'impact' => $impact,
                'risk_score' => $score,
                'risk_level' => RiskAssessment::levelForScore($score),
                'mitigation_plan' => $mitigation,
                'standard_reference' => $standard,
                'status' => $status,
            ]);
        }
    }

    private function seedAudits(User $head): void
    {
        $data = [
            ['AUD-2026-001', 'DRP_Restore_Drill', 'Disaster Recovery Restore Drill (6 Bulanan)', 'SNI ISO 27001 / ITIL 4', '2026-06-15', '2026-12-15', 6, 'Restore SAP ERP berhasil dalam 4 jam; dokumentasi lengkap.', 'Overdue'],
            ['AUD-2026-002', 'SoD_Access_Audit', 'Audit Segregation of Duties ERP/OT', 'SNI ISO 27001 / UU PDP', '2026-08-01', '2027-02-01', 6, 'Terdapat 2 akun dengan hak akses ganda; sedang ditindaklanjuti.', 'Due_Soon'],
            ['AUD-2026-003', 'Maritime_Cyber_Compliance', 'Maritime Cyber Risk Management Compliance', 'IMO MSC-FAL.1/Circ.3', '2026-11-20', '2027-05-20', 6, 'Pemindaian kerentanan kapal dan jaringan OT memenuhi standar.', 'Compliant'],
        ];

        foreach ($data as [$code, $type, $title, $standard, $last, $next, $interval, $findings, $status]) {
            ComplianceAudit::create([
                'audit_code' => $code,
                'audit_type' => $type,
                'title' => $title,
                'standard_ref' => $standard,
                'last_execution_date' => $last,
                'next_due_date' => $next,
                'interval_months' => $interval,
                'findings_summary' => $findings,
                'compliance_status' => $status,
                'auditor_id' => $head->id,
            ]);
        }
    }

    private function seedIncidents(User $engineer, User $head): void
    {
        $detectedActive = now()->subHours(6);

        $active = CriticalIncident::create([
            'incident_code' => 'INC-2026-001',
            'title' => 'Ransomware Detection pada Jaringan OT Dermaga 2',
            'incident_category' => 'Ransomware',
            'bssn_severity' => 'Kritikal_P1',
            'affected_zone' => 'Zona_OT',
            'chronology' => 'Anomali enkripsi terdeteksi pada PLC Crane Dermaga 2. Tim OT segera mengisolasi segmen jaringan terdampak dan memutus koneksi ke sistem produksi.',
            'immediate_action' => 'Isolasi segmen OT, pemutusan akses jarak jauh, dan aktivasi tim respons insiden.',
            'detected_at' => $detectedActive,
            'escalation_deadline' => $detectedActive->copy()->addHours(24),
            'escalated_at' => null,
            'escalation_status' => 'Pending_Escalation',
            'incident_status' => 'Active_Investigation',
            'reported_by_id' => $engineer->id,
            'escalated_by_id' => null,
        ]);

        IncidentMessage::create([
            'incident_id' => $active->id,
            'user_id' => $engineer->id,
            'message' => 'Tim OT sudah mengisolasi segmen PLC Crane Dermaga 2. Tidak ada indikasi penyebaran ke zona IT.',
            'created_at' => $detectedActive->copy()->addMinutes(20),
        ]);
        IncidentMessage::create([
            'incident_id' => $active->id,
            'user_id' => $head->id,
            'message' => 'Baik, lanjutkan forensik dan siapkan flash report. Eskalasi harus dilakukan sebelum batas 24 jam.',
            'created_at' => $detectedActive->copy()->addMinutes(35),
        ]);
        IncidentMessage::create([
            'incident_id' => $active->id,
            'user_id' => $engineer->id,
            'message' => 'Siap. Sampel malware sedang dikirim ke laboratorium forensik CSIRT.',
            'created_at' => $detectedActive->copy()->addMinutes(50),
        ]);

        $detectedResolved = now()->subDays(3);

        CriticalIncident::create([
            'incident_code' => 'INC-2026-002',
            'title' => 'Core Network Down Lebih Dari 1 Jam',
            'incident_category' => 'Core_Network_Down_Over_1H',
            'bssn_severity' => 'Tinggi_P2',
            'affected_zone' => 'Zona_IT',
            'chronology' => 'Gangguan pada core switch menyebabkan jaringan inti down selama 1 jam 20 menit, berdampak pada akses ERP dan komunikasi internal.',
            'immediate_action' => 'Failover ke jalur redundan dan restart layanan core switch.',
            'detected_at' => $detectedResolved,
            'escalation_deadline' => $detectedResolved->copy()->addHours(24),
            'escalated_at' => $detectedResolved->copy()->addHours(6),
            'escalation_status' => 'Escalated_On_Time',
            'incident_status' => 'Resolved',
            'reported_by_id' => $engineer->id,
            'escalated_by_id' => $head->id,
        ]);
    }

    private function seedAuditLogs(User $head): void
    {
        $entries = [
            ['CREATE', 'IT/OT Asset', 'AST-IT-001', 'Registrasi aset Core Switch Yard A'],
            ['APPROVE', 'SOP Document', 'SOP-MGT-IT-01', 'Disahkan oleh EVP Cyber IT & OT'],
            ['APPROVE', 'RFC Request', 'RFC-2026-004', 'RFC disetujui oleh Head of IT'],
        ];

        foreach ($entries as [$action, $module, $reference, $details]) {
            AuditLog::create([
                'user_id' => $head->id,
                'user_name' => $head->name,
                'user_role' => $head->role,
                'action' => $action,
                'module' => $module,
                'record_reference' => $reference,
                'details' => $details,
                'ip_address' => '127.0.0.1',
                'created_at' => now()->subMinutes(rand(5, 120)),
            ]);
        }
    }

    private function lifecycleFor(string $eolDate): string
    {
        $now = now()->startOfDay();
        $eol = Carbon::parse($eolDate)->startOfDay();

        if ($eol->lt($now)) {
            return 'End_of_Life';
        }

        if ($eol->diffInMonths($now) <= 12) {
            return 'Approaching_EoL';
        }

        return 'Active';
    }
}
