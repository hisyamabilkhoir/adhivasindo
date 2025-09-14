<?php

namespace App\Controllers;

use Midtrans\Snap;

class AdminController extends BaseController
{
    public function __construct()
    {
        helper("form");
    }
    public function dashboard()
    {
        $apiUrl = "http://127.0.0.1:8000/api/classes?per_page=3&page=1";

        // Inisialisasi curl
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPGET, true);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            session()->setFlashdata('msg', "Terjadi kesalahan: $error_msg");
            session()->setFlashdata('msg_status', 'error');
            return redirect()->to(base_url('/admin'));
        }

        curl_close($ch);

        // Decode JSON
        $result = json_decode($response, true);

        $data = [];
        if ($result['success']) {
            $data['classes'] = $result['data']['data']; // Ambil array classes
        } else {
            $data['classes'] = [];
            session()->setFlashdata('msg', "Gagal mengambil data: " . $result['message']);
            session()->setFlashdata('msg_status', 'error');
        }

        // === GET MODULS ===
        $ch = curl_init('http://127.0.0.1:8000/api/moduls?per_page=1&page=1');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $respModuls = curl_exec($ch);
        curl_close($ch);

        $dataModuls = json_decode($respModuls, true);
        $moduls = $dataModuls['data']['data'] ?? [];

        // Ambil modul pertama
        $firstModul = !empty($moduls) ? $moduls[0] : null;
        $data['firstModul'] = $firstModul;

        $token = session()->get('token'); // ambil token dari session

        if (!$token) {
            session()->setFlashdata('msg', "<strong>Maaf, logout gagal.</strong><br>Token tidak ditemukan, silakan login dulu.");
            session()->setFlashdata('msg_status', 'danger');
            return redirect()->to(base_url('/'));
        }

        // === GET PROFILE ===
        $ch = curl_init('http://127.0.0.1:8000/api/profile');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token,
        ]);
        $profile = curl_exec($ch);
        curl_close($ch);

        $profile = json_decode($profile, true);
        $data['profile'] = $profile;

        // === GET Jadwal ===
        $ch = curl_init('http://127.0.0.1:8000/api/schedules?per_page=3&page=1');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $schedules = curl_exec($ch);
        curl_close($ch);

        $schedules = json_decode($schedules, true);
        $data['schedules'] = $schedules;

        // === GET Report ===
        $ch = curl_init('http://127.0.0.1:8000/api/reports?per_page=3&page=1');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $reports = curl_exec($ch);
        curl_close($ch);

        $reports = json_decode($reports, true);
        $data['reports'] = $reports;



        // Kirim ke view
        return view('admin/dashboard', $data);
    }

    public function classes()
    {
        $token = session()->get('token'); // ambil token dari session

        if (!$token) {
            session()->setFlashdata('msg', "<strong>Maaf, logout gagal.</strong><br>Token tidak ditemukan, silakan login dulu.");
            session()->setFlashdata('msg_status', 'danger');
            return redirect()->to(base_url('/'));
        }

        // === GET PROFILE ===
        $ch = curl_init('http://127.0.0.1:8000/api/profile');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token,
        ]);
        $profile = curl_exec($ch);
        curl_close($ch);

        $profile = json_decode($profile, true);
        $data['profile'] = $profile;

        $apiUrl = "http://127.0.0.1:8000/api/classes?per_page=10&page=1";

        // Inisialisasi curl
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPGET, true);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            session()->setFlashdata('msg', "Terjadi kesalahan: $error_msg");
            session()->setFlashdata('msg_status', 'error');
            return redirect()->to(base_url('/admin'));
        }

        curl_close($ch);

        // Decode JSON
        $classes = json_decode($response, true);
        $data['classes'] = $classes;

        // Kirim ke view
        return view('admin/classes', $data);
    }

    public function moduls()
    {
        $token = session()->get('token'); // ambil token dari session

        if (!$token) {
            session()->setFlashdata('msg', "<strong>Maaf, logout gagal.</strong><br>Token tidak ditemukan, silakan login dulu.");
            session()->setFlashdata('msg_status', 'danger');
            return redirect()->to(base_url('/'));
        }

        // === GET PROFILE ===
        $ch = curl_init('http://127.0.0.1:8000/api/profile');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token,
        ]);
        $profile = curl_exec($ch);
        curl_close($ch);

        $profile = json_decode($profile, true);
        $data['profile'] = $profile;

        $apiUrl = "http://127.0.0.1:8000/api/moduls?per_page=10&page=1";

        // Inisialisasi curl
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPGET, true);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            session()->setFlashdata('msg', "Terjadi kesalahan: $error_msg");
            session()->setFlashdata('msg_status', 'error');
            return redirect()->to(base_url('/admin'));
        }

        curl_close($ch);

        // Decode JSON
        $moduls = json_decode($response, true);
        $data['moduls'] = $moduls;

        // Kirim ke view
        return view('admin/moduls', $data);
    }

    public function schedules()
    {
        $token = session()->get('token'); // ambil token dari session

        if (!$token) {
            session()->setFlashdata('msg', "<strong>Maaf, logout gagal.</strong><br>Token tidak ditemukan, silakan login dulu.");
            session()->setFlashdata('msg_status', 'danger');
            return redirect()->to(base_url('/'));
        }

        // === GET PROFILE ===
        $ch = curl_init('http://127.0.0.1:8000/api/profile');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token,
        ]);
        $profile = curl_exec($ch);
        curl_close($ch);

        $profile = json_decode($profile, true);
        $data['profile'] = $profile;

        $apiUrl = "http://127.0.0.1:8000/api/schedules?per_page=10&page=1";

        // Inisialisasi curl
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPGET, true);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            session()->setFlashdata('msg', "Terjadi kesalahan: $error_msg");
            session()->setFlashdata('msg_status', 'error');
            return redirect()->to(base_url('/admin'));
        }

        curl_close($ch);

        // Decode JSON
        $schedules = json_decode($response, true);
        $data['schedules'] = $schedules;

        // Kirim ke view
        return view('admin/schedules', $data);
    }

    public function reports()
    {
        $token = session()->get('token'); // ambil token dari session

        if (!$token) {
            session()->setFlashdata('msg', "<strong>Maaf, logout gagal.</strong><br>Token tidak ditemukan, silakan login dulu.");
            session()->setFlashdata('msg_status', 'danger');
            return redirect()->to(base_url('/'));
        }

        // === GET PROFILE ===
        $ch = curl_init('http://127.0.0.1:8000/api/profile');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token,
        ]);
        $profile = curl_exec($ch);
        curl_close($ch);

        $profile = json_decode($profile, true);
        $data['profile'] = $profile;

        $apiUrl = "http://127.0.0.1:8000/api/reports?per_page=10&page=1";

        // Inisialisasi curl
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPGET, true);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            session()->setFlashdata('msg', "Terjadi kesalahan: $error_msg");
            session()->setFlashdata('msg_status', 'error');
            return redirect()->to(base_url('/admin'));
        }

        curl_close($ch);

        // Decode JSON
        $reports = json_decode($response, true);
        $data['reports'] = $reports;

        // Kirim ke view
        return view('admin/reports', $data);
    }

    public function profile()
    {
        $token = session()->get('token'); // ambil token dari session

        if (!$token) {
            session()->setFlashdata('msg', "<strong>Maaf, logout gagal.</strong><br>Token tidak ditemukan, silakan login dulu.");
            session()->setFlashdata('msg_status', 'danger');
            return redirect()->to(base_url('/'));
        }

        // === GET PROFILE ===
        $ch = curl_init('http://127.0.0.1:8000/api/profile');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token,
        ]);
        $profile = curl_exec($ch);
        curl_close($ch);

        $profile = json_decode($profile, true);
        $data['profile'] = $profile;

        // Kirim ke view
        return view('admin/profile', $data);
    }

    public function students()
    {
        $token = session()->get('token'); // ambil token dari session

        if (!$token) {
            session()->setFlashdata('msg', "<strong>Maaf, logout gagal.</strong><br>Token tidak ditemukan, silakan login dulu.");
            session()->setFlashdata('msg_status', 'danger');
            return redirect()->to(base_url('/'));
        }

        // === GET PROFILE ===
        $ch = curl_init('http://127.0.0.1:8000/api/profile');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token,
        ]);
        $profile = curl_exec($ch);
        curl_close($ch);

        $profile = json_decode($profile, true);
        $data['profile'] = $profile;

        $apiUrl = "http://127.0.0.1:8000/api/users?per_page=10&page=1&role=3";

        // Inisialisasi curl
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPGET, true);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            session()->setFlashdata('msg', "Terjadi kesalahan: $error_msg");
            session()->setFlashdata('msg_status', 'error');
            return redirect()->to(base_url('/admin'));
        }

        curl_close($ch);

        // Decode JSON
        $students = json_decode($response, true);
        $data['students'] = $students;

        // Kirim ke view
        return view('admin/students', $data);
    }

    public function mentors()
    {
        $token = session()->get('token'); // ambil token dari session

        if (!$token) {
            session()->setFlashdata('msg', "<strong>Maaf, logout gagal.</strong><br>Token tidak ditemukan, silakan login dulu.");
            session()->setFlashdata('msg_status', 'danger');
            return redirect()->to(base_url('/'));
        }

        // === GET PROFILE ===
        $ch = curl_init('http://127.0.0.1:8000/api/profile');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token,
        ]);
        $profile = curl_exec($ch);
        curl_close($ch);

        $profile = json_decode($profile, true);
        $data['profile'] = $profile;

        $apiUrl = "http://127.0.0.1:8000/api/users?per_page=10&page=1&role=2";

        // Inisialisasi curl
        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPGET, true);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            session()->setFlashdata('msg', "Terjadi kesalahan: $error_msg");
            session()->setFlashdata('msg_status', 'error');
            return redirect()->to(base_url('/admin'));
        }

        curl_close($ch);

        // Decode JSON
        $mentors = json_decode($response, true);
        $data['mentors'] = $mentors;

        // Kirim ke view
        return view('admin/mentors', $data);
    }
}
