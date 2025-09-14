<?php

namespace App\Controllers;

use Midtrans\Snap;
use App\Libraries\ApiClient;
use CodeIgniter\HTTP\Exceptions\HTTPException;

class AuthController extends BaseController
{
    protected $api;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->db = \Config\Database::connect();
        $this->validation =  \Config\Services::validation();

        helper("form");
        $this->api = new ApiClient();
    }

    public function process_login()
    {
        // Ambil input
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Inisialisasi curl
        $ch = curl_init('http://127.0.0.1:8000/api/login');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, [
            'email' => $email,
            'password' => $password,
        ]);

        // Eksekusi curl
        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            // Tangani error curl (misal network error)
            $error_msg = curl_error($ch);
            curl_close($ch);
            session()->setFlashdata('msg', "Terjadi kesalahan: $error_msg");
            session()->setFlashdata('msg_status', 'danger');
            return redirect()->to(base_url('/'));
        }

        curl_close($ch);

        // Decode JSON
        $result = json_decode($response);

        // Tangani message dinamis
        $message = "Login gagal";
        if (isset($result->message)) {
            if (is_string($result->message)) {
                $message = $result->message;
            } elseif (is_object($result->message) || is_array($result->message)) {
                $messages = [];
                foreach ($result->message as $key => $msgs) {
                    if (is_array($msgs)) {
                        $messages[] = implode(' ', $msgs);
                    } else {
                        $messages[] = $msgs;
                    }
                }
                $message = implode('<br>', $messages);
            }
        }

        // Cek login berhasil
        if (!empty($result->success) && $result->success === true) {
            $session_data = [
                "user_id"         => $result->user->id,
                "name"         => $result->user->name,
                "token"           => $result->token ?? null,
                'logged_in_admin' => true,
            ];
            session()->set($session_data);
            return redirect()->to(base_url('/app-admin/dashboard'));
        } else {
            session()->setFlashdata('msg', "<strong>Maaf, login gagal.</strong><br>$message");
            session()->setFlashdata('msg_status', 'danger');
            return redirect()->to(base_url('/'));
        }
    }

    public function process_register()
    {
        // Ambil input
        $name                 = $this->request->getPost('name');
        $email                = $this->request->getPost('email');
        $password             = $this->request->getPost('password');
        $password_confirmation = $this->request->getPost('password_confirmation');
        $role                 = $this->request->getPost('role');
        $image                = $this->request->getFile('image');

        // Siapkan data POST
        $postFields = [
            'name'                  => $name,
            'email'                 => $email,
            'password'              => $password,
            'password_confirmation' => $password_confirmation,
            'role'                  => $role,
        ];

        // Kalau ada file yang diupload
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $postFields['image'] = new \CURLFile(
                $image->getTempName(),
                $image->getMimeType(),
                $image->getName()
            );
        }

        // Inisialisasi curl
        $ch = curl_init('http://127.0.0.1:8000/api/register');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $postFields);

        // Eksekusi curl
        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            session()->setFlashdata('msg', "Terjadi kesalahan: $error_msg");
            session()->setFlashdata('msg_status', 'danger');
            return redirect()->to(base_url('/register'));
        }

        curl_close($ch);

        // Decode JSON
        $result = json_decode($response);

        // Tangani message dinamis
        $message = "Registrasi gagal";
        if (isset($result->message)) {
            if (is_string($result->message)) {
                $message = $result->message;
            } elseif (is_object($result->message) || is_array($result->message)) {
                $messages = [];
                foreach ($result->message as $key => $msgs) {
                    if (is_array($msgs)) {
                        $messages[] = implode(' ', $msgs);
                    } else {
                        $messages[] = $msgs;
                    }
                }
                $message = implode('<br>', $messages);
            }
        }

        // Cek register berhasil
        if (!empty($result->success) && $result->success === true) {
            session()->setFlashdata('msg', "<strong>Registrasi Berhasil.</strong><br>Silahkan login !");
            session()->setFlashdata('msg_status', 'success');
            return redirect()->to(base_url('/'));
        } else {
            session()->setFlashdata('msg', "<strong>Maaf, registrasi gagal.</strong><br>$message");
            session()->setFlashdata('msg_status', 'danger');
            return redirect()->to(base_url('/register'));
        }
    }


    public function login()
    {
        $data = [
            'title' => 'Halaman Login',
        ];
        return view('admin/login', $data);
    }

    public function register()
    {
        $data = [
            'title' => 'Halaman Register',
        ];
        return view('admin/register', $data);
    }

    public function logout()
    {
        $token = session()->get('token'); // ambil token dari session

        if (!$token) {
            session()->setFlashdata('msg', "<strong>Maaf, logout gagal.</strong><br>Token tidak ditemukan, silakan login dulu.");
            session()->setFlashdata('msg_status', 'danger');
            return redirect()->to(base_url('/'));
        }

        $ch = curl_init('http://127.0.0.1:8000/api/logout');
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "DELETE");
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Content-Type: application/json',
            'Authorization: Bearer ' . $token,
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);

        if ($result && isset($result['success']) && $result['success'] === true) {
            // hapus session
            session()->destroy();
            session()->setFlashdata('msg', "<strong>Logout berhasil.</strong>");
            session()->setFlashdata('msg_status', 'success');
            return redirect()->to(base_url('/'));
        } else {
            session()->setFlashdata('msg', "<strong>Maaf, logout gagal.</strong><br>" . ($result['message'] ?? 'Terjadi kesalahan'));
            session()->setFlashdata('msg_status', 'danger');
            return redirect()->to(base_url('/'));
        }
    }
}
