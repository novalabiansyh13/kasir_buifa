<?php

namespace App\Models;

use CodeIgniter\Model;

class KasbonModel extends Model
{
    protected $table            = 'kasbon as a';
    protected $primaryKey       = 'id_kasbon';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'nama_pelanggan',
        'no_telepon',
        'tanggal_kasbon',
        'total_kasbon',
        'total_terbayar',
        'sisa_kasbon',
        'status',
        'catatan',
        'id_transaksi',
        'createddate',
        'createdby',
        'updateddate',
        'updatedby',
    ];

    public function __construct()
    {
        parent::__construct();
        $this->db = db_connect();
        $this->builder = $this->db->table($this->table);
    }

    public function searchable()
    {
        return [
            null,
            'a.tanggal',
            'a.jam',
            'a.nama_pelanggan',
            'a.total_kasbon',
            'a.total_terbayar',
            'a.sisa_kasbon',
            'a.status',
            null,
        ];
    }

    public function getKasbonList($status = null, $startDate = null, $endDate = null)
    {
        $builder = $this->db->table('kasbon k')
            ->select("k.id_kasbon, 
                      TO_CHAR(k.tanggal_kasbon, 'DD/MM/YYYY') as tanggal, 
                      TO_CHAR(k.tanggal_kasbon, 'HH24:MI') as jam, 
                      k.nama_pelanggan, 
                      COALESCE(k.no_telepon, '-') as no_telepon, 
                      k.total_kasbon, 
                      k.total_terbayar, 
                      k.sisa_kasbon, 
                      k.status, 
                      COALESCE(k.catatan, '-') as catatan, 
                      k.id_transaksi", false)
            ->orderBy('k.tanggal_kasbon', 'DESC')
            ->orderBy('k.id_kasbon', 'DESC');

        if (!empty($status) && in_array($status, ['belum_lunas', 'lunas'], true)) {
            $builder->where('k.status', $status);
        }

        if (!empty($startDate)) {
            $builder->where('DATE(k.tanggal_kasbon) >=', $startDate);
        }
        if (!empty($endDate)) {
            $builder->where('DATE(k.tanggal_kasbon) <=', $endDate);
        }

        return $this->db->table('(' . $builder->getCompiledSelect() . ') as a');
    }

    public function getSummary($startDate = null, $endDate = null)
    {
        $where = '';
        $params = [];
        if (!empty($startDate) && !empty($endDate)) {
            $where = "WHERE DATE(tanggal_kasbon) >= ? AND DATE(tanggal_kasbon) <= ?";
            $params = [$startDate, $endDate];
        } elseif (!empty($startDate)) {
            $where = "WHERE DATE(tanggal_kasbon) >= ?";
            $params = [$startDate];
        } elseif (!empty($endDate)) {
            $where = "WHERE DATE(tanggal_kasbon) <= ?";
            $params = [$endDate];
        }

        $row = $this->db->query("
            SELECT 
                COALESCE(SUM(CASE WHEN status = 'belum_lunas' THEN sisa_kasbon ELSE 0 END), 0) AS total_sisa_piutang,
                COALESCE(SUM(total_kasbon), 0) AS total_kasbon,
                COALESCE(SUM(total_terbayar), 0) AS total_terbayar,
                COUNT(CASE WHEN status = 'belum_lunas' THEN 1 END) AS count_belum_lunas,
                COUNT(CASE WHEN status = 'lunas' THEN 1 END) AS count_lunas,
                COUNT(id_kasbon) AS total_kasbon_count
            FROM kasbon
            {$where}
        ", $params)->getRowArray();

        return [
            'total_sisa_piutang' => (float) ($row['total_sisa_piutang'] ?? 0),
            'total_kasbon'       => (float) ($row['total_kasbon'] ?? 0),
            'total_terbayar'     => (float) ($row['total_terbayar'] ?? 0),
            'count_belum_lunas'  => (int) ($row['count_belum_lunas'] ?? 0),
            'count_lunas'        => (int) ($row['count_lunas'] ?? 0),
            'total_kasbon_count' => (int) ($row['total_kasbon_count'] ?? 0),
        ];
    }

    public function getOne($id = '')
    {
        return $this->builder->select('a.*')->where('a.id_kasbon', $id)->get()->getRowArray();
    }

    public function store($data)
    {
        $now = date('Y-m-d H:i:s');
        $username = function_exists('getCurrentUsername') ? getCurrentUsername() : 'system';
        if (empty($data['createddate'])) {
            $data['createddate'] = $now;
        }
        if (empty($data['createdby'])) {
            $data['createdby'] = $username;
        }
        if (empty($data['updateddate'])) {
            $data['updateddate'] = $now;
        }
        if (empty($data['updatedby'])) {
            $data['updatedby'] = $username;
        }

        $this->builder->insert($data);
        return $this->db->insertID();
    }

    public function edit($data, $id)
    {
        $data['updateddate'] = date('Y-m-d H:i:s');
        if (empty($data['updatedby']) && function_exists('getCurrentUsername')) {
            $data['updatedby'] = getCurrentUsername();
        }
        return $this->builder->update($data, ['id_kasbon' => $id]);
    }

    public function destroy($id)
    {
        return $this->builder->delete(['id_kasbon' => $id]);
    }
}
