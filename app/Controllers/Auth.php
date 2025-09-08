<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class Auth extends BaseController
{
    public function __construct()
    {
        $this->admin = new AdminModel();
    }

    public function index() {
        return redirect()->to(site_url('login'));
    }

    public function login() {
        if (session('id_admin')) {
            return redirect()->to(site_url('dashboard'));
        }
        return view('auth/login');
    }

    public function loginProcess() {
        $post = $this->request->getPost();
        $query = $this->admin->table('tb_admin')->getWhere(['username' => $post['username']]);
        $user = $query->getRow();
        
        if ($user) {
            if (password_verify($post['password'], $user->password)) {
                $params = ['id_admin' => $user->id_admin];
                session()->set($params);

                return redirect()->to(site_url('dashboard'));
            } else {
                return redirect()->back()->with('error', 'Password anda salah!');
            }
        } else {
            return redirect()->back()->with('error', 'Username tidak ditemukan!');
        }
        
        // $captcha_response = $this->request->getVar('g-recaptcha-response');

		// if ($captcha_response != '') {
		// 	$keySecret = '6Lef1fokAAAAAMlt5b3-XBajw2C7Pyd-fPDstYAl';

		// 	$check = array(
		// 		'secret'		=>	$keySecret,
		// 		'response'		=>	$this->request->getVar('g-recaptcha-response')
		// 	);

		// 	$startProcess = curl_init();
		// 	curl_setopt($startProcess, CURLOPT_URL, "https://www.google.com/recaptcha/api/siteverify");
		// 	curl_setopt($startProcess, CURLOPT_POST, true);
		// 	curl_setopt($startProcess, CURLOPT_POSTFIELDS, http_build_query($check));
		// 	curl_setopt($startProcess, CURLOPT_SSL_VERIFYPEER, false);
		// 	curl_setopt($startProcess, CURLOPT_RETURNTRANSFER, true);

		// 	$receiveData = curl_exec($startProcess);
		// 	$finalResponse = json_decode($receiveData, true);
            
		// 	if($finalResponse['success'])
		// 	{
		// 		$post = $this->request->getPost();
        //         $query = $this->admin->table('tb_admin')->getWhere(['username' => $post['username']]);
        //         $user = $query->getRow();
                
        //         if ($user) {
        //             if (password_verify($post['password'], $user->password)) {
        //                 $params = ['id_admin' => $user->id_admin];
        //                 session()->set($params);

        //                 return redirect()->to(site_url('dashboard'));
        //             } else {
        //                 return redirect()->back()->with('error', 'Password anda salah!');
        //             }
        //         } else {
        //             return redirect()->back()->with('error', 'Username tidak ditemukan!');
        //         }
		// 	} else {
		// 		return redirect()->back()->with('error', 'Validasi Gagal!');
		// 	}
		// }
		// else
		// {
		// 	return redirect()->back()->with('error', 'Validasi Gagal!');
		// }
    }

    public function logout() {
        session()->remove('id_admin');
        return redirect()->to(site_url('login'));
    }

    public function register() {
        return view('auth/register');
    }

    public function registerProcess() {
        $data = [
            'nama_admin' => $this->request->getVar('nama_admin'),
            'username' => $this->request->getVar('username'),
            'password' => password_hash($this->request->getVar('password'), PASSWORD_BCRYPT)
        ];

        $this->admin->table('tb_admin')->insert($data);

        if ($this->admin->affectedRows() > 0) {
            return redirect()->to(site_url('login'))->with('success', 'Berhasil Membuat Akun');
        }
    }
}
