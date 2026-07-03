<?php

namespace App\Libraries;

// ============================================================
// NODE STRUCTURES (ADT)
// ============================================================

/**
 * TransactionNode — Node untuk Queue
 */
class TransactionNode
{
    public string  $id;
    public string  $timestamp;
    public string  $actor;        // Nama pelaku
    public string  $role;         // petani | pabrik | distributor | retailer
    public string  $produk;       // Nama produk teh
    public string  $varietas;     // Varietas / jenis teh
    public string  $asal;         // Asal kebun / daerah
    public float   $jumlah;
    public string  $satuan;
    public string  $keterangan;   // Informasi tambahan per role
    public ?TransactionNode $next = null;

    public function __construct(array $data)
    {
        $this->id          = $data['id']          ?? uniqid('TXN-', true);
        $this->timestamp   = $data['timestamp']   ?? date('Y-m-d H:i:s');
        $this->actor       = $data['actor']        ?? '';
        $this->role        = $data['role']         ?? 'petani';
        $this->produk      = $data['produk']       ?? '';
        $this->varietas    = $data['varietas']     ?? '';
        $this->asal        = $data['asal']         ?? '';
        $this->jumlah      = (float)($data['jumlah'] ?? 0);
        $this->satuan      = $data['satuan']       ?? 'kg';
        $this->keterangan  = $data['keterangan']   ?? '';
        $this->next        = null;
    }

    public function serialize(): string
    {
        return implode('|', [
            $this->id, $this->timestamp, $this->actor,
            $this->role, $this->produk, $this->varietas,
            $this->asal, $this->jumlah, $this->satuan,
            $this->keterangan,
        ]);
    }
}


/**
 * BlockNode — Node untuk Singly Linked List
 */
class BlockNode
{
    public int    $index;
    public string $timestamp;
    public array  $transactions;
    public string $merkleRoot;
    public string $prevHash;
    public string $hash;
    public ?BlockNode $next = null;

    public function __construct(int $index, array $transactions, string $prevHash)
    {
        $this->index        = $index;
        $this->timestamp    = date('Y-m-d H:i:s');
        $this->transactions = $transactions;
        $this->prevHash     = $prevHash;
        $this->merkleRoot   = '';
        $this->hash         = '';
        $this->next         = null;
    }

    public function calculateHash(): string
    {
        $payload = $this->index
            . $this->timestamp
            . $this->merkleRoot
            . $this->prevHash
            . json_encode($this->transactions);
        return hash('sha256', $payload);
    }
}


/**
 * MerkleNode — Node untuk Binary Tree
 */
class MerkleNode
{
    public string      $hash;
    public ?MerkleNode $left  = null;
    public ?MerkleNode $right = null;

    public function __construct(string $hash)
    {
        $this->hash  = $hash;
        $this->left  = null;
        $this->right = null;
    }
}


// ============================================================
// ADT 1 — QUEUE (FIFO)
// ============================================================

class TransactionQueue
{
    private ?TransactionNode $head = null;
    private ?TransactionNode $tail = null;
    private int              $size = 0;

    /** O(1) */
    public function enqueue(array $data): TransactionNode
    {
        $node = new TransactionNode($data);
        if ($this->tail === null) {
            $this->head = $node;
            $this->tail = $node;
        } else {
            $this->tail->next = $node;
            $this->tail       = $node;
        }
        $this->size++;
        return $node;
    }

    /** O(1) */
    public function dequeue(): ?TransactionNode
    {
        if ($this->head === null) return null;
        $node       = $this->head;
        $this->head = $this->head->next;
        if ($this->head === null) $this->tail = null;
        $node->next = null;
        $this->size--;
        return $node;
    }

    public function peek(): ?TransactionNode { return $this->head; }

    public function drainAll(): array
    {
        $items = [];
        while (!$this->isEmpty()) $items[] = $this->dequeue();
        return $items;
    }

    public function isEmpty(): bool { return $this->size === 0; }
    public function getSize(): int  { return $this->size; }

    public function toArray(): array
    {
        $result = []; $current = $this->head;
        while ($current !== null) {
            $result[]  = $current;
            $current   = $current->next;
        }
        return $result;
    }
}


// ============================================================
// ADT 2 — MERKLE TREE
// ============================================================

class MerkleTree
{
    private ?MerkleNode $root       = null;
    private array       $leafHashes = [];

    /** O(n log n) */
    public function build(array $transactions): string
    {
        if (empty($transactions)) {
            $this->root = new MerkleNode(hash('sha256', ''));
            return $this->root->hash;
        }
        $leaves = [];
        foreach ($transactions as $tx) {
            $txData  = is_array($tx) ? json_encode($tx) : (string)$tx;
            $hash    = hash('sha256', $txData);
            $this->leafHashes[] = $hash;
            $leaves[] = new MerkleNode($hash);
        }
        $this->root = $this->buildTree($leaves);
        return $this->root->hash;
    }

    private function buildTree(array $nodes): MerkleNode
    {
        if (count($nodes) === 1) return $nodes[0];
        if (count($nodes) % 2 !== 0) $nodes[] = end($nodes);
        $parents = [];
        for ($i = 0; $i < count($nodes); $i += 2) {
            $parent        = new MerkleNode(hash('sha256', $nodes[$i]->hash . $nodes[$i+1]->hash));
            $parent->left  = $nodes[$i];
            $parent->right = $nodes[$i+1];
            $parents[]     = $parent;
        }
        return $this->buildTree($parents);
    }

    public function verify(string $txHash): bool  { return in_array($txHash, $this->leafHashes, true); }
    public function getRootHash(): string          { return $this->root?->hash ?? ''; }

    public function toArray(): array
    {
        if ($this->root === null) return [];
        return $this->nodeToArray($this->root);
    }

    private function nodeToArray(MerkleNode $node): array
    {
        $result = ['hash' => $node->hash, 'left' => null, 'right' => null];
        if ($node->left)  $result['left']  = $this->nodeToArray($node->left);
        if ($node->right) $result['right'] = $this->nodeToArray($node->right);
        return $result;
    }
}


// ============================================================
// ADT 3 — SINGLY LINKED LIST (TeaBlockchain)
// ============================================================

class TeaBlockchain
{
    private ?BlockNode $head   = null;
    private ?BlockNode $tail   = null;
    private int        $length = 0;

    public function __construct() { $this->addGenesisBlock(); }

    private function addGenesisBlock(): void
    {
        $genesis             = new BlockNode(0, [], '0');
        $genesis->merkleRoot = hash('sha256', 'TEACHAIN_GENESIS');
        $genesis->hash       = $genesis->calculateHash();
        $this->head = $genesis;
        $this->tail = $genesis;
        $this->length = 1;
    }

    /** O(n log n) */
    public function addBlock(array $transactions): BlockNode
    {
        $newBlock             = new BlockNode($this->length, $transactions, $this->tail->hash);
        $merkle               = new MerkleTree();
        $newBlock->merkleRoot = $merkle->build($transactions);
        $newBlock->hash       = $newBlock->calculateHash();
        $this->tail->next     = $newBlock;
        $this->tail           = $newBlock;
        $this->length++;
        return $newBlock;
    }

    /** O(n) */
    public function validateChain(): array
    {
        $current = $this->head;
        while ($current !== null && $current->next !== null) {
            $next = $current->next;
            if ($next->prevHash !== $current->hash)
                return ['valid' => false, 'broken_at' => $next->index,
                        'reason' => "prevHash blok #{$next->index} tidak cocok dengan hash blok #{$current->index}"];
            if ($next->hash !== $next->calculateHash())
                return ['valid' => false, 'broken_at' => $next->index,
                        'reason' => "Hash blok #{$next->index} telah dimanipulasi"];
            $current = $current->next;
        }
        return ['valid' => true, 'broken_at' => null, 'reason' => 'Semua blok valid'];
    }

    /** O(n) */
    public function getBlockByIndex(int $index): ?BlockNode
    {
        $current = $this->head;
        while ($current !== null) {
            if ($current->index === $index) return $current;
            $current = $current->next;
        }
        return null;
    }

    /** O(n*m) */
    public function searchByProduk(string $produk): array
    {
        $results = []; $current = $this->head;
        while ($current !== null) {
            foreach ($current->transactions as $tx)
                if (isset($tx['produk']) && stripos($tx['produk'], $produk) !== false)
                    $results[] = ['block' => $current->index, 'tx' => $tx];
            $current = $current->next;
        }
        return $results;
    }

    public function toArray(): array
    {
        $result = []; $current = $this->head;
        while ($current !== null) {
            $result[] = [
                'index'        => $current->index,
                'timestamp'    => $current->timestamp,
                'transactions' => $current->transactions,
                'merkleRoot'   => $current->merkleRoot,
                'prevHash'     => $current->prevHash,
                'hash'         => $current->hash,
            ];
            $current = $current->next;
        }
        return $result;
    }

    public function getLength(): int      { return $this->length; }
    public function getHead(): ?BlockNode { return $this->head; }
    public function getTail(): ?BlockNode { return $this->tail; }
}