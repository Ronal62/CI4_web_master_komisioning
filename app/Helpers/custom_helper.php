<?php
    $db = \Config\Database::connect();
    
    function userLogin() {
        $db = \Config\Database::connect();
        return $db->table('tb_admin')->where('id_admin', session('id_admin'))->get()->getRow();
    }

    function countData($table) {
        $db = \Config\Database::connect();
        return $db->table($table)->countAllResults();
    }
    
    function countDataMonthly($table, $column) {
        $db = \Config\Database::connect();
        return $db->table($table)
                    ->where("{$column} >=",date('Y-m-01'))
                    ->where("{$column} <=", date('Y-m-t', strtotime(date('Y-m-01'))))
                    ->countAllResults();
    }
    
    function countDataDaily($table, $column) {
        $db = \Config\Database::connect();
        return $db->table($table)
                    ->where("{$column} >=", date('Y-m-d'))
                    ->where("{$column} <=", date('Y-m-d'))
                    ->countAllResults();
    }

    function countKDMMonthly() {
        $db = \Config\Database::connect();
        return $db->table('tb_formkp')
                    ->join('tb_sectoral', 'tb_sectoral.id_sec = tb_formkp.id_sec', 'left')
                    ->groupStart()->like('nama_sec', 'SBS')
                    ->orlike('nama_sec', 'SBU')
                    ->orlike('nama_sec', 'SDA')
                    ->orlike('nama_sec', 'SBB')
                    ->orlike('nama_sec', 'GSK')
                    ->orlike('nama_sec', 'PKS')
                    ->groupEnd()
                    ->groupStart()->where('tgl_komisioning >=', date('Y-m-01'))
                    ->where('tgl_komisioning <=', date('Y-m-t', strtotime(date('Y-m-01'))))
                    ->groupEnd()
                    ->countAllResults();

    }
    
    function countKDMDaily() {
        $db = \Config\Database::connect();
        return $db->table('tb_formkp')
                    ->join('tb_sectoral', 'tb_sectoral.id_sec = tb_formkp.id_sec', 'left')
                    ->groupStart()->like('nama_sec', 'SBS')
                    ->orlike('nama_sec', 'SBU')
                    ->orlike('nama_sec', 'SDA')
                    ->orlike('nama_sec', 'SBB')
                    ->orlike('nama_sec', 'GSK')
                    ->orlike('nama_sec', 'PKS')
                    ->groupEnd()
                    ->groupStart()->where('tgl_komisioning >=', date('Y-m-d'))
                    ->where('tgl_komisioning <=', date('Y-m-d'))
                    ->groupEnd()
                    ->countAllResults();

    }
    
    function countKDBMonthly() {
        $db = \Config\Database::connect();
        return $db->table('tb_formkp')
                    ->join('tb_sectoral', 'tb_sectoral.id_sec = tb_formkp.id_sec', 'left')
                    ->groupStart()->like('nama_sec', 'MJK')
                    ->orlike('nama_sec', 'BJG')
                    ->orlike('nama_sec', 'KDR')
                    ->orlike('nama_sec', 'MDN')
                    ->orlike('nama_sec', 'PNG')
                    ->groupEnd()
                    ->groupStart()->where('tgl_komisioning >=', date('Y-m-01'))
                    ->where('tgl_komisioning <=', date('Y-m-t', strtotime(date('Y-m-01'))))
                    ->groupEnd()
                    ->countAllResults();

    }
    
    function countKDBDaily() {
        $db = \Config\Database::connect();
        return $db->table('tb_formkp')
                    ->join('tb_sectoral', 'tb_sectoral.id_sec = tb_formkp.id_sec', 'left')
                    ->groupStart()->like('nama_sec', 'MJK')
                    ->orlike('nama_sec', 'BJG')
                    ->orlike('nama_sec', 'KDR')
                    ->orlike('nama_sec', 'MDN')
                    ->orlike('nama_sec', 'PNG')
                    ->groupEnd()
                    ->groupStart()->where('tgl_komisioning >=', date('Y-m-d'))
                    ->where('tgl_komisioning <=', date('Y-m-d'))
                    ->groupEnd()
                    ->countAllResults();

    }
    
    function countKDTMonthly() {
        $db = \Config\Database::connect();
        return $db->table('tb_formkp')
                    ->join('tb_sectoral', 'tb_sectoral.id_sec = tb_formkp.id_sec', 'left')
                    ->groupStart()->like('nama_sec', 'PSR')
                    ->orlike('nama_sec', 'MLG')
                    ->orlike('nama_sec', 'STB')
                    ->orlike('nama_sec', 'BWI')
                    ->orlike('nama_sec', 'JMB')
                    ->groupEnd()
                    ->groupStart()->where('tgl_komisioning >=', date('Y-m-01'))
                    ->where('tgl_komisioning <=', date('Y-m-t', strtotime(date('Y-m-01'))))
                    ->groupEnd()
                    ->countAllResults();

    }
    
    function countKDTDaily() {
        $db = \Config\Database::connect();
        return $db->table('tb_formkp')
                    ->join('tb_sectoral', 'tb_sectoral.id_sec = tb_formkp.id_sec', 'left')
                    ->groupStart()->like('nama_sec', 'PSR')
                    ->orlike('nama_sec', 'MLG')
                    ->orlike('nama_sec', 'STB')
                    ->orlike('nama_sec', 'BWI')
                    ->orlike('nama_sec', 'JMB')
                    ->groupEnd()
                    ->groupStart()->where('tgl_komisioning >=', date('Y-m-d'))
                    ->where('tgl_komisioning <=', date('Y-m-d'))
                    ->groupEnd()
                    ->countAllResults();

    }

    function countFDMMonthly() {
        $db = \Config\Database::connect();
        return $db->table('tb_formpeny')
                    ->join('tb_garduinduk', 'tb_garduinduk.id_gi = tb_formpeny.id_gi', 'left')
                    ->groupStart()->like('nama_dcc', 'METROPOLIS')->groupEnd()
                    ->groupStart()->where('tgl_kom >=', date('Y-m-01'))
                    ->where('tgl_kom <=', date('Y-m-t', strtotime(date('Y-m-01'))))
                    ->groupEnd()
                    ->countAllResults();

    }
    
    function countFDMDaily() {
        $db = \Config\Database::connect();
        return $db->table('tb_formpeny')
                    ->join('tb_garduinduk', 'tb_garduinduk.id_gi = tb_formpeny.id_gi', 'left')
                    ->groupStart()->like('nama_dcc', 'METROPOLIS')->groupEnd()
                    ->groupStart()->where('tgl_kom >=', date('Y-m-d'))
                    ->where('tgl_kom <=', date('Y-m-d'))
                    ->groupEnd()
                    ->countAllResults();

    }
    
    function countFDBMonthly() {
        $db = \Config\Database::connect();
        return $db->table('tb_formpeny')
                    ->join('tb_garduinduk', 'tb_garduinduk.id_gi = tb_formpeny.id_gi', 'left')
                    ->groupStart()->like('nama_dcc', 'BARAT')->groupEnd()
                    ->groupStart()->where('tgl_kom >=', date('Y-m-01'))
                    ->where('tgl_kom <=', date('Y-m-t', strtotime(date('Y-m-01'))))
                    ->groupEnd()
                    ->countAllResults();

    }
    
    function countFDBDaily() {
        $db = \Config\Database::connect();
        return $db->table('tb_formpeny')
                    ->join('tb_garduinduk', 'tb_garduinduk.id_gi = tb_formpeny.id_gi', 'left')
                    ->groupStart()->like('nama_dcc', 'BARAT')->groupEnd()
                    ->groupStart()->where('tgl_kom >=', date('Y-m-d'))
                    ->where('tgl_kom <=', date('Y-m-d'))
                    ->groupEnd()
                    ->countAllResults();

    }
    
    function countFDTMonthly() {
        $db = \Config\Database::connect();
        return $db->table('tb_formpeny')
                    ->join('tb_garduinduk', 'tb_garduinduk.id_gi = tb_formpeny.id_gi', 'left')
                    ->groupStart()->like('nama_dcc', 'TIMUR')->groupEnd()
                    ->groupStart()->where('tgl_kom >=', date('Y-m-01'))
                    ->where('tgl_kom <=', date('Y-m-t', strtotime(date('Y-m-01'))))
                    ->groupEnd()
                    ->countAllResults();

    }
    
    function countFDTDaily() {
        $db = \Config\Database::connect();
        return $db->table('tb_formpeny')
                    ->join('tb_garduinduk', 'tb_garduinduk.id_gi = tb_formpeny.id_gi', 'left')
                    ->groupStart()->like('nama_dcc', 'TIMUR')->groupEnd()
                    ->groupStart()->where('tgl_kom >=', date('Y-m-d'))
                    ->where('tgl_kom <=', date('Y-m-d'))
                    ->groupEnd()
                    ->countAllResults();

    }
?>