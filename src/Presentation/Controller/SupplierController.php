<?php

declare(strict_types=1);

namespace App\Presentation\Controller;

use App\Application\Service\ContextService;
use App\Core\Auth;
use App\Core\Session;
use App\Domain\Repository\SupplierRepositoryInterface;

final class SupplierController extends BaseController
{
    public function __construct(
        private SupplierRepositoryInterface $supplierRepository,
        private ContextService $contextService
    ) {
    }

    public function index(): void
    {
        Auth::requireAuth();

        $page = max(1, (int) ($_GET['page'] ?? 1));
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $suppliers = $this->supplierRepository->paginate($limit, $offset);
        $count = $this->supplierRepository->count();
        $ctx = $this->contextService->topbar();

        $this->view('supplier/index', [
            'suppliers' => $suppliers,
            'page' => $page,
            'pages' => max(1, (int) ceil($count / $limit)),
            'profile' => $ctx['profile'],
            'admin' => $ctx['admin'],
        ]);
    }

    public function create(): void
    {
        Auth::requireAuth();

        $ok = $this->supplierRepository->create([
            'nama' => trim((string) ($_POST['nama'] ?? '')),
            'telepon' => trim((string) ($_POST['telepon'] ?? '')),
            'alamat' => trim((string) ($_POST['alamat'] ?? '')),
        ]);

        Session::flash($ok ? 'success' : 'error', $ok ? 'Menambahkan Suplier Sukses' : 'Menambahkan Suplier Gagal');
        $this->redirect('suppliers');
    }

    public function editForm(): void
    {
        Auth::requireAuth();

        $id = (int) ($_GET['id'] ?? 0);
        $supplier = $this->supplierRepository->findById($id);
        $ctx = $this->contextService->topbar();

        $this->view('supplier/edit', [
            'supplier' => $supplier,
            'profile' => $ctx['profile'],
            'admin' => $ctx['admin'],
        ]);
    }

    public function editProcess(): void
    {
        Auth::requireAuth();

        $id = (int) ($_GET['id'] ?? 0);
        $ok = $this->supplierRepository->update($id, [
            'nama' => trim((string) ($_POST['nama'] ?? '')),
            'telepon' => trim((string) ($_POST['telepon'] ?? '')),
            'alamat' => trim((string) ($_POST['alamat'] ?? '')),
        ]);

        if ($ok) {
            Session::flash('success', 'Mengedit Suplier Sukses');
            $this->redirect('suppliers');
        }

        Session::flash('error', 'Mengedit Suplier Gagal');
        $this->redirect('suppliers-edit&id=' . $id);
    }

    public function delete(): void
    {
        Auth::requireAuth();

        $id = (int) ($_GET['id'] ?? 0);
        $this->supplierRepository->delete($id);
        Session::flash('success', 'Menghapus Suplier Sukses');
        $this->redirect('suppliers');
    }
}
