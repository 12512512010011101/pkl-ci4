<?php

namespace App\Libraries;

/**
 * Menyiapkan data grafik dashboard (tanpa SQL di view).
 *
 * ChartData::build($ids) -> array siap di-json_encode untuk partial dashboard/_charts.php.
 *   $ids = null          : seluruh siswa (admin)
 *   $ids = [1, 2, ...]   : hanya siswa tertentu (pembimbing: bimbingannya; siswa: dirinya sendiri)
 */
class ChartData
{
    private const JOURNAL_LABELS = ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'];
    private const LEAVE_LABELS   = ['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak'];

    public static function build(?array $ids, int $days = 14, bool $perCompany = false): array
    {
        $chart = [
            'trend'   => self::trend($ids, $days),
            'summary' => self::summary($ids),
            'journal' => self::statusCounts('journals', $ids, self::JOURNAL_LABELS),
            'leave'   => self::statusCounts('leave_requests', $ids, self::LEAVE_LABELS),
        ];
        if ($perCompany) {
            $chart['company'] = self::perCompany();
        }

        return $chart;
    }

    /** Filter siswa; array kosong dianggap "tidak ada siswa" (bukan "semua"). */
    private static function scope($builder, ?array $ids, string $column = 'student_id')
    {
        if ($ids !== null) {
            $builder->whereIn($column, $ids ?: [0]);
        }

        return $builder;
    }

    /** Jumlah hadir / izin / sakit per hari untuk $days hari terakhir. */
    private static function trend(?array $ids, int $days): array
    {
        $days = max(1, min(60, $days));
        $from = date('Y-m-d', strtotime('-' . ($days - 1) . ' days'));

        $b = db_connect()->table('attendances')
            ->select('date AS d, status AS st, COUNT(*) AS n', false)
            ->where('date >=', $from)->where('date <=', date('Y-m-d'))
            ->groupBy('date, status');
        $rows = self::scope($b, $ids)->get()->getResultArray();

        $labels = $dates = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $ts       = strtotime("-{$i} days");
            $dates[]  = date('Y-m-d', $ts);
            $labels[] = date('d/m', $ts);
        }
        $series = ['hadir' => array_fill(0, $days, 0), 'izin' => array_fill(0, $days, 0), 'sakit' => array_fill(0, $days, 0)];
        $index  = array_flip($dates);
        foreach ($rows as $r) {
            if (isset($series[$r['st']], $index[$r['d']])) {
                $series[$r['st']][$index[$r['d']]] = (int) $r['n'];
            }
        }

        return ['labels' => $labels] + $series;
    }

    /** Total hadir / izin / sakit sepanjang PKL. */
    private static function summary(?array $ids): array
    {
        $b = db_connect()->table('attendances')->select('status AS st, COUNT(*) AS n', false)->groupBy('status');
        $out = ['hadir' => 0, 'izin' => 0, 'sakit' => 0];
        foreach (self::scope($b, $ids)->get()->getResultArray() as $r) {
            if (isset($out[$r['st']])) {
                $out[$r['st']] = (int) $r['n'];
            }
        }

        return ['labels' => ['Hadir', 'Izin', 'Sakit'], 'values' => array_values($out)];
    }

    /** Jumlah per status (menunggu / disetujui / ditolak) untuk tabel jurnal atau izin. */
    private static function statusCounts(string $table, ?array $ids, array $labels): array
    {
        $b   = db_connect()->table($table)->select('status AS st, COUNT(*) AS n', false)->groupBy('status');
        $out = array_fill_keys(array_keys($labels), 0);
        foreach (self::scope($b, $ids)->get()->getResultArray() as $r) {
            if (isset($out[$r['st']])) {
                $out[$r['st']] = (int) $r['n'];
            }
        }

        return ['keys' => array_keys($labels), 'labels' => array_values($labels), 'values' => array_values($out)];
    }

    /** Jumlah siswa per tempat PKL (hanya yang punya siswa; maksimal 8 teratas). */
    private static function perCompany(): array
    {
        $rows = db_connect()->table('companies')
            ->select('companies.name AS name, COUNT(students.id) AS n', false)
            ->join('students', 'students.company_id = companies.id')
            ->groupBy('companies.id, companies.name')
            ->orderBy('n', 'DESC')->limit(8)->get()->getResultArray();

        return ['labels' => array_column($rows, 'name'), 'values' => array_map('intval', array_column($rows, 'n'))];
    }
}
