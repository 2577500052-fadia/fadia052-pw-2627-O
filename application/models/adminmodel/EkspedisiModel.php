<?php
class EkspedisiModel extends CI_Model {

    function dtekspedisi() {
        return $this->db->get('ekspedisi');
    }

    function buatkode() {
        $row = $this->db->select('kd_ekspedisi')->order_by('kd_ekspedisi', 'DESC')->limit(1)->get('ekspedisi')->row();
        $num = $row ? intval(substr($row->kd_ekspedisi, 1)) + 1 : 1;
        return 'E' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    function simpanekspedisi($data) {
        $this->db->insert('ekspedisi', $data);
    }

    function ubahdataekspedisi($kdekspedisi, $data) {
        $this->db->where('kd_ekspedisi', $kdekspedisi);
        $this->db->update('ekspedisi', $data);
    }

    function hapusdata($kdekspedisi) {
        $this->db->where('kd_ekspedisi', $kdekspedisi);
        $this->db->delete('ekspedisi');
    }
}