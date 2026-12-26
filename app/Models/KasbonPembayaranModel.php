<?php

namespace App\Models;

use CodeIgniter\Model;

class KasbonPembayaranModel extends Model
{
    protected $table            = 'kasbon_pembayaran as a';
    protected $primaryKey       = 'id_pembayaran';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'id_kasbon',
        'tanggal_bayar',
        'nominal_bayar',
        'catatan',
        'createddate',
        'createdby',
    ];

    public function __construct()
    {
        parent::__construct();
        $this->db = db_connect();
        $this->builder = $this->db->table($this->table);
    }

    public function getByKasbon(int $idKasbon): array
    {
        return $this->builder
            ->select("a.id_pembayaran, 
                      a.id_kasbon, 
                      TO_CHAR(a.tanggal_bayar, 'DD/MM/YYYY HH24:MI') as tanggal_bayar_formatted, 
                      a.tanggal_bayar, 
                      a.nominal_bayar, 
                      COALESCE(a.catatan, '-') as catatan, 
                      a.createdby")
            ->where('a.id_kasbon', $idKasbon)
            ->orderBy('a.tanggal_bayar', 'DESC')
            ->orderBy('a.id_pembayaran', 'DESC')
            ->get()
            ->getResultArray();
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

        $this->builder->insert($data);
        return $this->db->insertID();
    }

    public function destroyByKasbon(int $idKasbon)
    {
        return $this->builder->delete(['id_kasbon' => $idKasbon]);
    }
}
