<?php

namespace App\Controllers;

/**
 * Pemantauan absensi berbasis lokasi (pembimbing dan admin).
 * Pembimbing melihat siswa bimbingannya; admin melihat semua siswa.
 * Route dijaga filter 'auth:pembimbing,admin'.
 */
class Monitoring extends PklController
{
    /**
     * Peta + tabel absensi satu hari. Parameter: ?date=YYYY-MM-DD (default hari ini).
     *
     * Variabel untuk view monitoring/attendance:
     *   $date, $prev, $next (null bila sudah hari ini), $isToday, $isAdmin
     *   $summary  : ['hadir', 'izin', 'sakit', 'belum', 'total']
     *   $rows     : satu baris per siswa (lihat select di bawah)
     *   $markers  : titik absen: ['name', 'type' (masuk|pulang), 'lat', 'lng', 'time', 'distance', 'accuracy']
     *   $companies: lokasi PKL yang sudah dikunci: ['name', 'lat', 'lng', 'radius']
     */
    public function attendance()
    {
        $today = date('Y-m-d');
        $date  = $this->validDate((string) $this->request->getGet('date')) ?? $today;
        if ($date > $today) {
            $date = $today;
        }

        $db = db_connect();
        $b  = $db->table('students')
            ->select('students.id AS student_id, users.name, students.kelas, companies.name AS company_name,
                companies.latitude AS c_lat, companies.longitude AS c_lng, companies.radius_m,
                a.status, a.check_in, a.check_out, a.note,
                a.check_in_lat, a.check_in_lng, a.check_in_distance_m, a.check_in_accuracy_m,
                a.check_out_lat, a.check_out_lng, a.check_out_distance_m, a.check_out_accuracy_m', false)
            ->join('users', 'users.id = students.user_id')
            ->join('companies', 'companies.id = students.company_id', 'left')
            ->join('attendances a', 'a.student_id = students.id AND a.date = ' . $db->escape($date), 'left')
            ->where('students.start_date <=', $date)
            ->where('students.end_date >=', $date)
            ->orderBy('users.name');

        $isAdmin = session('role') === 'admin';
        if (! $isAdmin) {
            $b->where('students.mentor_id', session('user_id'));
        }
        $rows = $b->get()->getResultArray();

        $summary = ['hadir' => 0, 'izin' => 0, 'sakit' => 0, 'belum' => 0, 'total' => count($rows)];
        $markers = [];
        $comps   = [];
        foreach ($rows as $r) {
            $key = $r['status'] ?? 'belum';
            $summary[isset($summary[$key]) ? $key : 'belum']++;

            foreach (['in' => 'masuk', 'out' => 'pulang'] as $p => $type) {
                if ($r["check_{$p}_lat"] !== null && $r["check_{$p}_lng"] !== null) {
                    $markers[] = [
                        'name'     => $r['name'],
                        'type'     => $type,
                        'lat'      => (float) $r["check_{$p}_lat"],
                        'lng'      => (float) $r["check_{$p}_lng"],
                        'time'     => substr((string) $r["check_{$p}"], 0, 5),
                        'distance' => $r["check_{$p}_distance_m"] !== null ? (int) $r["check_{$p}_distance_m"] : null,
                        'accuracy' => $r["check_{$p}_accuracy_m"] !== null ? (int) $r["check_{$p}_accuracy_m"] : null,
                    ];
                }
            }
            if ($r['c_lat'] !== null && $r['c_lng'] !== null && $r['company_name'] !== null) {
                $comps[$r['company_name']] = [
                    'name'   => $r['company_name'],
                    'lat'    => (float) $r['c_lat'],
                    'lng'    => (float) $r['c_lng'],
                    'radius' => (int) ($r['radius_m'] ?: 100),
                ];
            }
        }

        return view('monitoring/attendance', [
            'date'      => $date,
            'prev'      => date('Y-m-d', strtotime($date . ' -1 day')),
            'next'      => $date < $today ? date('Y-m-d', strtotime($date . ' +1 day')) : null,
            'isToday'   => $date === $today,
            'isAdmin'   => $isAdmin,
            'summary'   => $summary,
            'rows'      => $rows,
            'markers'   => $markers,
            'companies' => array_values($comps),
        ]);
    }

    /** Mengembalikan tanggal Y-m-d yang valid, atau null. */
    private function validDate(string $s): ?string
    {
        $d = \DateTime::createFromFormat('Y-m-d', $s);

        return $d && $d->format('Y-m-d') === $s ? $s : null;
    }
}
