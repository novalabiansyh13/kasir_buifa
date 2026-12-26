<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateKasbonTables extends Migration
{
    public function up(): void
    {
        // 1. Tambah kolom metode_bayar pada tabel transaksi jika belum ada
        $this->db->query("
            ALTER TABLE transaksi 
            ADD COLUMN IF NOT EXISTS metode_bayar VARCHAR(20) DEFAULT 'tunai' NOT NULL
        ");

        // 2. Tabel Kasbon (Header Piutang Pelanggan)
        $this->db->query("
            CREATE TABLE IF NOT EXISTS kasbon (
                id_kasbon       SERIAL PRIMARY KEY,
                nama_pelanggan  VARCHAR(100) NOT NULL,
                no_telepon      VARCHAR(20) DEFAULT NULL,
                tanggal_kasbon  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                total_kasbon    NUMERIC(12, 2) NOT NULL DEFAULT 0,
                total_terbayar  NUMERIC(12, 2) NOT NULL DEFAULT 0,
                sisa_kasbon     NUMERIC(12, 2) NOT NULL DEFAULT 0,
                status          VARCHAR(20) NOT NULL DEFAULT 'belum_lunas',
                catatan         TEXT DEFAULT NULL,
                id_transaksi    INT REFERENCES transaksi(id_transaksi) ON DELETE SET NULL,
                createddate     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                createdby       VARCHAR(100) DEFAULT NULL,
                updateddate     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updatedby       VARCHAR(100) DEFAULT NULL
            )
        ");

        // 3. Tabel Kasbon Pembayaran (Riwayat Setoran / Cicilan Kasbon)
        $this->db->query("
            CREATE TABLE IF NOT EXISTS kasbon_pembayaran (
                id_pembayaran   SERIAL PRIMARY KEY,
                id_kasbon       INT NOT NULL REFERENCES kasbon(id_kasbon) ON DELETE CASCADE,
                tanggal_bayar   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                nominal_bayar   NUMERIC(12, 2) NOT NULL,
                catatan         VARCHAR(255) DEFAULT NULL,
                createddate     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                createdby       VARCHAR(100) DEFAULT NULL
            )
        ");
    }

    public function down(): void
    {
        $this->db->query('DROP TABLE IF EXISTS kasbon_pembayaran');
        $this->db->query('DROP TABLE IF EXISTS kasbon');
        $this->db->query('ALTER TABLE transaksi DROP COLUMN IF EXISTS metode_bayar');
    }
}
