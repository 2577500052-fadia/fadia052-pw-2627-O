<?php
class EkspedisiController extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model("adminmodel/EkspedisiModel");
    }

    public function index() {
        $data['dtekspedisi'] = $this->EkspedisiModel->dtekspedisi()->result();
        $pesan = $this->session->flashdata('pesan');
        $data['pesan'] = $pesan ? $pesan : '';
        
        $this->load->view('layout/header');
        $this->load->view('layout/sidebar');
        $this->load->view('adminview/ekspedisiView', $data);
        $this->load->view('layout/footer');
    }

    public function tambahekspedisi() {
        $kd = $this->EkspedisiModel->buatkode();
        $data = [
            'kd_ekspedisi'   => $kd,
            'nama_ekspedisi' => $this->input->post('nmekspedisi'),
            'tujuan'         => $this->input->post('tujuan'),
            'ongkir'         => $this->input->post('ongkir')
        ];
        $this->EkspedisiModel->simpanekspedisi($data);
        $this->session->set_flashdata('pesan', 'Data ekspedisi berhasil disimpan!');
        redirect('admincontroller/EkspedisiController');
    }

    public function ubahekspedisi() {
        $kd = $this->input->post('kdekspedisi');
        $data = [
            'nama_ekspedisi' => $this->input->post('nmekspedisi'),
            'tujuan'         => $this->input->post('tujuan'),
            'ongkir'         => $this->input->post('ongkir')
        ];
        $this->EkspedisiModel->ubahdataekspedisi($kd, $data);
        $this->session->set_flashdata('pesan', 'Data ekspedisi berhasil diubah..!');
        redirect('admincontroller/EkspedisiController');
    }

    public function hapus($kdekspedisi) {
        $this->EkspedisiModel->hapusdata($kdekspedisi);
        $this->session->set_flashdata('pesan', 'Data ekspedisi berhasil dihapus..!');
        redirect('admincontroller/EkspedisiController');
    }
}