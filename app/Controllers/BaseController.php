<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use App\Models\User;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    protected $User;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var list<string>
     */
    protected $helpers = [];

    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */
    // protected $session;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        $this->User = new User;
        // E.g.: $this->session = service('session');
    }

    /**
     * Check if user is logged in
     */
    protected function isLoggedIn()
    {
        return session()->get('isLoggedIn') === true;
    }

    /**
     * Get current user data from session
     */
    protected function getCurrentUser()
    {
        if ($this->isLoggedIn()) {
            return [
                'user_id' => session()->get('user_id'),
                'username' => session()->get('username'),
                'nama' => session()->get('nama'),
                'role' => session()->get('role')
            ];
        }
        return null;
    }

    /**
     * Check if user has specific role
     */
    protected function hasRole($role)
    {
        return session()->get('role') === $role;
    }

    /**
     * Require authentication - redirect to login if not logged in
     */
    protected function requireAuth()
    {
        if (!$this->isLoggedIn()) {
            return redirect()->to('/')->with('error', 'Silakan login terlebih dahulu');
        }
        return null;
    }

    /**
     * Require specific role - redirect with error if user doesn't have required role
     */
    protected function requireRole($requiredRole)
    {
        $authCheck = $this->requireAuth();
        if ($authCheck) return $authCheck;

        if (!$this->hasRole($requiredRole)) {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        return null;
    }

    /**
     * Require any of the specified roles
     */
    protected function requireAnyRole($roles)
    {
        $authCheck = $this->requireAuth();
        if ($authCheck) return $authCheck;

        $currentRole = session()->get('role');
        if (!in_array($currentRole, $roles)) {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses ke halaman ini');
        }
        return null;
    }
}
