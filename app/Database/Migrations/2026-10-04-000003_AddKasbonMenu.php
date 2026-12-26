<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddKasbonMenu extends Migration
{
    public function up(): void
    {
        // 1. Cek apakah menu kasbon sudah ada
        $existing = $this->db->query("SELECT menuid FROM msmenu WHERE url = 'kasbon'")->getRowArray();
        
        if (empty($existing)) {
            $now = date('Y-m-d H:i:s');
            // Ambil parent Transaction (menuid 9 atau URL # dengan nama Transaction)
            $parent = $this->db->query("SELECT menuid FROM msmenu WHERE menuname = 'Transaction' AND parentid = 0 LIMIT 1")->getRowArray();
            $parentId = !empty($parent['menuid']) ? (int) $parent['menuid'] : 9;

            $this->db->query("
                INSERT INTO msmenu (menuname, url, icon, parentid, sequence, is_active, createdby, createddate)
                VALUES ('Buku Kasbon', 'kasbon', 'bi bi-journal-bookmark-fill', {$parentId}, 5, true, 'system', '{$now}')
            ");

            $newMenu = $this->db->query("SELECT menuid FROM msmenu WHERE url = 'kasbon'")->getRowArray();
            $menuId = (int) $newMenu['menuid'];

            // 2. Berikan hak akses ke semua role yang ada (Administrator & Kasir)
            $roles = $this->db->query("SELECT roleid FROM msrole")->getResultArray();
            foreach ($roles as $r) {
                $roleId = (int) $r['roleid'];
                $this->db->query("
                    INSERT INTO msaccessmenu (roleid, menuid, createdby, createddate, updatedby, updateddate)
                    VALUES ({$roleId}, {$menuId}, 'system', '{$now}', 'system', '{$now}')
                    ON CONFLICT DO NOTHING
                ");
            }

            // Berikan juga ke admin user utama jika ada row dengan userid
            $this->db->query("
                INSERT INTO msaccessmenu (userid, menuid, createdby, createddate, updatedby, updateddate)
                VALUES (1, {$menuId}, 'system', '{$now}', 'system', '{$now}')
                ON CONFLICT DO NOTHING
            ");
        }
    }

    public function down(): void
    {
        $existing = $this->db->query("SELECT menuid FROM msmenu WHERE url = 'kasbon'")->getRowArray();
        if (!empty($existing)) {
            $menuId = (int) $existing['menuid'];
            $this->db->query("DELETE FROM msaccessmenu WHERE menuid = {$menuId}");
            $this->db->query("DELETE FROM msmenu WHERE menuid = {$menuId}");
        }
    }
}
