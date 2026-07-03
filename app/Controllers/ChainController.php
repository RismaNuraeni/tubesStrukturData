<?php

namespace App\Controllers;

use App\Libraries\ChainService;

class ChainController extends BaseController
{
    private ChainService $chainService;

    public function __construct()
    {
        $this->chainService = new ChainService();
    }

    // ----------------------------------------------------------------
    // DASHBOARD
    // ----------------------------------------------------------------

    public function index(): string
    {
        return view('dashboard/index', [
            'title'        => 'Dashboard — TeaChain',
            'chain_length' => $this->chainService->getChainLength(),
            'queue_size'   => $this->chainService->getQueueSize(),
            'validation'   => $this->chainService->validateChain(),
            'chain'        => $this->chainService->getChain(),
        ]);
    }

    // ----------------------------------------------------------------
    // QUEUE
    // ----------------------------------------------------------------

    public function queueForm(): string
    {
        return view('queue/form', [
            'title'      => 'Tambah Transaksi — TeaChain',
            'queue_size' => $this->chainService->getQueueSize(),
            'queue'      => $this->chainService->getQueueItems(),
        ]);
    }

    public function enqueue()
    {
        $rules = [
            'actor'      => 'required|min_length[3]',
            'role'       => 'required|in_list[petani,pabrik,distributor,retailer]',
            'produk'     => 'required|min_length[2]',
            'varietas'   => 'required',
            'asal'       => 'required',
            'jumlah'     => 'required|numeric|greater_than[0]',
            'satuan'     => 'required',
            'keterangan' => 'permit_empty',
        ];

        if (!$this->validate($rules))
            return redirect()->back()
                ->with('errors', $this->validator->getErrors())
                ->withInput();

        $result = $this->chainService->enqueueTransaction($this->request->getPost());

        return redirect()->to('/queue')
            ->with('success', $result['message']);
    }

    public function commitBlock()
    {
        $result = $this->chainService->commitQueueToBlock();

        if ($result['success'])
            return redirect()->to('/chain')
                ->with('success', $result['message']);

        return redirect()->back()->with('error', $result['message']);
    }

    // ----------------------------------------------------------------
    // CHAIN
    // ----------------------------------------------------------------

    public function viewChain(): string
    {
        return view('chain/list', [
            'title'      => 'Rantai Blok — TeaChain',
            'chain'      => $this->chainService->getChain(),
            'validation' => $this->chainService->validateChain(),
        ]);
    }

    public function viewBlock(int $index): string
    {
        $chain = $this->chainService->getChain();
        $block = $chain[$index] ?? null;

        return view('chain/block_detail', [
            'title' => "Detail Blok #{$index} — TeaChain",
            'block' => $block,
            'tree'  => $block ? $this->chainService->getMerkleTree($index) : [],
        ]);
    }

    // ----------------------------------------------------------------
    // VERIFIKASI
    // ----------------------------------------------------------------

    public function verify(): string
    {
        return view('verify/result', [
            'title'      => 'Verifikasi Rantai — TeaChain',
            'validation' => $this->chainService->validateChain(),
            'chain'      => $this->chainService->getChain(),
        ]);
    }

    public function tamper()
    {
        $result = $this->chainService->tamperBlock(
            (int) $this->request->getPost('block_index'),
            $this->request->getPost('field'),
            $this->request->getPost('new_value')
        );
        return redirect()->to('/verify')
            ->with($result['success'] ? 'warning' : 'error', $result['message']);
    }

    public function reset()
    {
        $this->chainService->resetChain();
        return redirect()->to('/')
            ->with('success', 'Rantai berhasil direset ke Genesis Block.');
    }

    // ----------------------------------------------------------------
    // TRACEABILITY / SEARCH
    // ----------------------------------------------------------------

    public function search(): string
    {
        $query   = $this->request->getGet('q') ?? '';
        $results = $query ? $this->chainService->searchByProduk($query) : [];

        return view('search/index', [
            'title'   => 'Lacak Produk Teh — TeaChain',
            'query'   => $query,
            'results' => $results,
        ]);
    }
}