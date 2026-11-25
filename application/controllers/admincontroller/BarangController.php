<?php
class BarangController extends CI_Controller{
    public function __construct(){
        parent::__construct();
        $this->load->model("adminmodel/BarangModel");
    }

    public function index(){
        $data['dtbarang']=$this->BarangModel->dtbrg()->result();
        $pesan = $this->session->flashdata('pesan');
        $data['pesan'] = $pesan ? $pesan : '';
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar');
        $this->load->view('adminview/barangView',$data);
        $this->load->view('layout/footer');
    }

    public function getbrg() {
        $kd = $this->BarangModel->buatkode();
        $config = [
            'upload_path'   => './gambar/',
            'allowed_types' => 'jpg|jpeg|png',
            'max_size'      => 2048,
            'file_name'     => $kd,
            'overwrite'     => TRUE
        ];
        $this->load->library('upload', $config);
        if (!$this->upload->do_upload('imgbrg')) {
            $this->session->set_flashdata('pesan', 'Format data jpg, jpeg, png dan max 2048 kb..!');
            redirect('admincontroller/BarangController');
        }
        $data = [
            'kd_barang'    => $kd,
            'nama_barang'  => $this->input->post('nmbrg'),
            'stok'         => $this->input->post('stok'),
            'harga'        => $this->input->post('hrgbrg'),
            'satuan'       => $this->input->post('satuan'),
            'keterangan'   => $this->input->post('ket'),
            'gambar'       => $this->upload->data('file_name')
        ];
        $this->BarangModel->simpanbrg($data);
        $this->session->set_flashdata('pesan', 'Data berhasil disimpan!');
        redirect('admincontroller/BarangController');
    }

    public function ubahbrg(){
        $kd=$this->input->post('kdbrg');
        $data=array(
            'nama_barang'=>$this->input->post('nmbrg'),
            'stok'=>$this->input->post('stok'),
            'harga'=>$this->input->post('hrgbrg'),
            'satuan'=>$this->input->post('satuan'),
            'keterangan'=>$this->input->post('ket')
        );

        if($_FILES['imgbrg']['name']==""){
            $this->BarangModel->ubahdatabrg($kd,$data);
        }else{
            $config = [
                'upload_path'   => './gambar/',
                'allowed_types' => 'jpg|jpeg|png',
                'max_size'      => 2048,
                'file_name'     => $kd,
                'overwrite'     => TRUE
            ];
            $this->load->library('upload', $config);
            if (!$this->upload->do_upload('imgbrg')) {
                $this->session->set_flashdata('pesan', 'Format data jpg, jpeg, png dan max 2048 kb..!');
                redirect('admincontroller/BarangController');
            }else{
                $data['gambar'] = $this->upload->data('file_name');
                $this->BarangModel->ubahdatabrg($kd,$data);
            }
        }
        $this->session->set_flashdata('pesan', 'Data berhasil diubah..!');
        redirect('admincontroller/BarangController');
    }

    public function hapus($kdbrg){
        $dtgbr = $this->BarangModel->namagambar($kdbrg);
        if ($dtgbr) {
            $nmbrg = $dtgbr->gambar;
            $this->BarangModel->hapusdata($kdbrg);
            $path = './gambar/' . $nmbrg;
            if (!empty($nmbrg) && file_exists($path)) {
                unlink($path);
            }
            $this->session->set_flashdata('pesan', 'Data berhasil dihapus..!');
        }
        redirect('admincontroller/BarangController');
    }
}