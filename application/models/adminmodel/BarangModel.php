
<?php
class BarangModel extends CI_Model{
    function dtbrg(){
        $caridat = $this->db->get('barang');
        return $caridat;
    }

    function buatkode() {
        $row = $this->db->select('kd_barang')->order_by('kd_barang', 'DESC')->limit(1)->get('barang')->row();
        $num = $row ? intval(substr($row->kd_barang, 1)) + 1 : 1;
        return 'B' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    function simpanbrg($data){
        $this->db->insert('barang',$data);
    }

    function ubahdatabrg($kdbarang,$data){
        $this->db->where('kd_barang',$kdbarang);
        $this->db->update('barang',$data);
    }

    function namagambar($kdbrg){
        return $this->db->get_where('barang', ['kd_barang' => $kdbrg])->row();
    }

    function hapusdata($kdbrg){
        $this->db->where('kd_barang', $kdbrg);
        $this->db->delete('barang');
    }
}
