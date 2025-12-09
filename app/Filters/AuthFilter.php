<?php
namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Skip auth check for login and logout pages
        $currentURL = current_url();
        if (strpos($currentURL, '/admin/login') !== false || 
            strpos($currentURL, '/admin/processLogin') !== false ||
            strpos($currentURL, '/admin/logout') !== false) {
            return true;
        }

        // Check if user is logged in
        if (!session()->get('logged_in')) {
            return redirect()->to('/admin/login')->with('error', 'Silakan login terlebih dahulu!');
        }

        return true;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return $response;
    }
}