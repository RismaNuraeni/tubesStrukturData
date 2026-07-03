<?php

namespace App\Libraries;

require_once __DIR__ . '/TeaChainADT.php';

class ChainService
{
    private TransactionQueue $queue;
    private TeaBlockchain    $chain;
    private const SESSION_KEY_CHAIN = 'teachain_chain_data';
    private const SESSION_KEY_QUEUE = 'teachain_queue_data';

    public function __construct()
    {
        $this->queue = new TransactionQueue();
        $this->chain = new TeaBlockchain();
        $this->loadFromSession();
    }

    // ----------------------------------------------------------------
    // QUEUE OPERATIONS
    // ----------------------------------------------------------------

    public function enqueueTransaction(array $data): array
    {
        $data['id']        = 'TXN-' . strtoupper(uniqid());
        $data['timestamp'] = date('Y-m-d H:i:s');
        $node = $this->queue->enqueue($data);
        $this->saveToSession();
        return [
            'success'    => true,
            'message'    => "Transaksi {$node->id} berhasil masuk ke antrean.",
            'tx_id'      => $node->id,
            'queue_size' => $this->queue->getSize(),
        ];
    }

    public function getQueueItems(): array
    {
        return array_map(fn($n) => $this->nodeToArray($n), $this->queue->toArray());
    }

    public function getQueueSize(): int { return $this->queue->getSize(); }

    // ----------------------------------------------------------------
    // BLOCK OPERATIONS
    // ----------------------------------------------------------------

    public function commitQueueToBlock(): array
    {
        if ($this->queue->isEmpty())
            return ['success' => false, 'message' => 'Queue kosong. Tambah transaksi terlebih dahulu.'];

        $txData = [];
        foreach ($this->queue->drainAll() as $node)
            $txData[] = $this->nodeToArray($node);

        $block = $this->chain->addBlock($txData);
        $this->saveToSession();

        return [
            'success'     => true,
            'message'     => "Blok #{$block->index} berhasil ditambahkan ke rantai.",
            'block_index' => $block->index,
            'tx_count'    => count($txData),
            'merkle_root' => $block->merkleRoot,
            'block_hash'  => $block->hash,
        ];
    }

    // ----------------------------------------------------------------
    // CHAIN OPERATIONS
    // ----------------------------------------------------------------

    public function getChain(): array     { return $this->chain->toArray(); }
    public function getChainLength(): int { return $this->chain->getLength(); }
    public function validateChain(): array { return $this->chain->validateChain(); }

    public function getMerkleTree(int $blockIndex): array
    {
        $block = $this->chain->getBlockByIndex($blockIndex);
        if (!$block) return [];
        $tree = new MerkleTree();
        $tree->build($block->transactions);
        return $tree->toArray();
    }

    public function searchByProduk(string $produk): array
    {
        return $this->chain->searchByProduk($produk);
    }

    // ----------------------------------------------------------------
    // DEMO TAMPER — Uji Immutability
    // ----------------------------------------------------------------

    public function tamperBlock(int $blockIndex, string $field, string $newValue): array
    {
        $chainData = session()->get(self::SESSION_KEY_CHAIN);
        if (!isset($chainData[$blockIndex]))
            return ['success' => false, 'message' => 'Blok tidak ditemukan.'];
        if ($blockIndex > 0 && isset($chainData[$blockIndex]['transactions'][0][$field])) {
            $chainData[$blockIndex]['transactions'][0][$field] = $newValue;
            session()->set(self::SESSION_KEY_CHAIN, $chainData);
            return ['success' => true,
                    'message' => "Data blok #{$blockIndex} berhasil dimanipulasi. Jalankan verifikasi untuk melihat hasilnya."];
        }
        return ['success' => false, 'message' => 'Field tidak dapat dimanipulasi.'];
    }

    public function resetChain(): void
    {
        session()->remove(self::SESSION_KEY_CHAIN);
        session()->remove(self::SESSION_KEY_QUEUE);
        $this->queue = new TransactionQueue();
        $this->chain = new TeaBlockchain();
    }

    // ----------------------------------------------------------------
    // SESSION PERSISTENCE
    // ----------------------------------------------------------------

    private function loadFromSession(): void
    {
        $chainData = session()->get(self::SESSION_KEY_CHAIN);
        $queueData = session()->get(self::SESSION_KEY_QUEUE);

        if (!empty($chainData) && is_array($chainData))
            foreach (array_slice($chainData, 1) as $b)
                $this->chain->addBlock($b['transactions']);

        if (!empty($queueData) && is_array($queueData))
            foreach ($queueData as $item)
                $this->queue->enqueue($item);
    }

    private function saveToSession(): void
    {
        session()->set(self::SESSION_KEY_CHAIN, $this->chain->toArray());
        session()->set(self::SESSION_KEY_QUEUE, array_map(
            fn($n) => $this->nodeToArray($n), $this->queue->toArray()
        ));
    }

    private function nodeToArray(TransactionNode $node): array
    {
        return [
            'id'          => $node->id,
            'timestamp'   => $node->timestamp,
            'actor'       => $node->actor,
            'role'        => $node->role,
            'produk'      => $node->produk,
            'varietas'    => $node->varietas,
            'asal'        => $node->asal,
            'jumlah'      => $node->jumlah,
            'satuan'      => $node->satuan,
            'keterangan'  => $node->keterangan,
        ];
    }
}