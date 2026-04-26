<?php

namespace App\Services;

use Kreait\Firebase\Contract\Database;
use Illuminate\Support\Facades\Log;
use Exception;

class FirebaseService
{
    protected Database $database;

    public function __construct(Database $database)
    {
        $this->database = $database;
    }

    public function getDatabase(): Database
    {
        return $this->database;
    }

    public function registerUser(array $data): string
    {
        try {
            $data['created_at'] = now()->toDateTimeString();
            $data['updated_at'] = now()->toDateTimeString();
            
            $postRef = $this->database->getReference('users')->push($data);
            return $postRef->getKey();
        } catch (Exception $e) {
            Log::error('Error registering user: ' . $e->getMessage());
            throw $e;
        }
    }

    public function authenticateUser(string $email, string $password): array
    {
        $start = microtime(true);
        try {
            // Fast lookup using orderByChild
            $snapshot = $this->database->getReference('users')
                ->orderByChild('email')
                ->equalTo($email)
                ->limitToFirst(1)
                ->getSnapshot();

            Log::info('Firebase RTDB authenticateUser query: ' . round((microtime(true) - $start) * 1000, 2) . 'ms');

            if (!$snapshot->hasChildren()) {
                throw new Exception('Barua pepe au Nenosiri sio sahihi.');
            }

            $users = $snapshot->getValue();
            $uid = array_key_first($users);
            $user = $users[$uid];

            // Verify using PHP's password_verify for bcrypt hashes
            if (!isset($user['password']) || !password_verify($password, $user['password'])) {
                throw new Exception('Barua pepe au Nenosiri sio sahihi.');
            }

            return array_merge(['id' => $uid], $user);
        } catch (Exception $e) {
            Log::error("Authentication error for ({$email}): " . $e->getMessage());
            throw $e;
        }
    }

    public function getUserByEmail(string $email): ?array
    {
        $start = microtime(true);
        try {
            $snapshot = $this->database->getReference('users')
                ->orderByChild('email')
                ->equalTo($email)
                ->limitToFirst(1)
                ->getSnapshot();

            if ($snapshot->hasChildren()) {
                $users = $snapshot->getValue();
                $uid = array_key_first($users);
                return array_merge(['id' => $uid], $users[$uid]);
            }
            return null;
        } catch (Exception $e) {
            Log::error("Error fetching user by email ({$email}): " . $e->getMessage());
            throw $e;
        }
    }

    public function getUserDetails(string $uid): ?array
    {
        try {
            $snapshot = $this->database->getReference('users/' . $uid)->getSnapshot();
            
            if ($snapshot->exists()) {
                return array_merge(['id' => $uid], $snapshot->getValue());
            }
            return null;
        } catch (Exception $e) {
            Log::error("Error fetching user details ({$uid}): " . $e->getMessage());
            throw $e;
        }
    }

    // --- Product Operations ---

    /**
     * Fetch all products from RTDB. Always returns an array.
     */
    public function getAllProducts(): array
    {
        try {
            $data = $this->database->getReference('products')->getValue() ?? [];
            
            $formatted = [];
            foreach ($data as $key => $product) {
                $formatted[] = array_merge(['id' => $key], $product);
            }
            return $formatted;
        } catch (Exception $e) {
            Log::error('Error fetching products: ' . $e->getMessage());
            return []; // Return empty array on error to prevent crash
        }
    }

    public function createProduct(array $data): string
    {
        try {
            $data['created_at'] = now()->toDateTimeString();
            $data['updated_at'] = now()->toDateTimeString();
            
            $postRef = $this->database->getReference('products')->push($data);
            return $postRef->getKey();
        } catch (Exception $e) {
            Log::error('Error creating product: ' . $e->getMessage());
            throw $e;
        }
    }

    public function updateProduct(string $id, array $data)
    {
        try {
            $data['updated_at'] = now()->toDateTimeString();
            $this->database->getReference('products/' . $id)->update($data);
            return true;
        } catch (Exception $e) {
            Log::error("Error updating product ({$id}): " . $e->getMessage());
            throw $e;
        }
    }

    public function deleteProduct(string $id)
    {
        try {
            $this->database->getReference('products/' . $id)->remove();
            return true;
        } catch (Exception $e) {
            Log::error("Error deleting product ({$id}): " . $e->getMessage());
            throw $e;
        }
    }

    public function getProduct(string $id): ?array
    {
        try {
            $snapshot = $this->database->getReference('products/' . $id)->getSnapshot();
            if ($snapshot->exists()) {
                return array_merge(['id' => $id], $snapshot->getValue());
            }
            return null;
        } catch (Exception $e) {
            Log::error("Error fetching product ({$id}): " . $e->getMessage());
            throw $e;
        }
    }

    // --- Sale Operations ---

    public function recordSale(array $data)
    {
        $start = microtime(true);
        try {
            $productId = $data['product_id'];
            $productRef = $this->database->getReference('products/' . $productId);
            $productSnapshot = $productRef->getSnapshot();

            if (!$productSnapshot->exists()) {
                throw new Exception("Bidhaa {$productId} haijapatikana.");
            }

            $productData = $productSnapshot->getValue();
            $currentStock = $productData['stock'] ?? 0;
            $quantityToSell = $data['quantity'] ?? 1;

            if ($currentStock < $quantityToSell) {
                throw new Exception("Stock haitoshi kwa bidhaa ya {$productData['name']}. Zimebaki: {$currentStock}");
            }

            // 1. Update Product Stock safely
            $newStock = $currentStock - $quantityToSell;
            $productRef->update([
                'stock' => $newStock,
                'updated_at' => now()->toDateTimeString()
            ]);

            // 2. Add Sale record
            $saleData = array_merge($data, [
                'created_at' => now()->toDateTimeString(),
            ]);
            
            $saleRef = $this->database->getReference('sales')->push($saleData);

            Log::info('Firebase RTDB recordSale transaction: ' . round((microtime(true) - $start) * 1000, 2) . 'ms');
            return $saleRef->getKey();
            
        } catch (Exception $e) {
            Log::error('RTDB transaction failed during recordSale: ' . $e->getMessage(), ['data' => $data]);
            throw $e;
        }
    }

    /**
     * Fetch all sales. Always returns an array.
     */
    public function getAllSales(?string $userId = null, int $limit = 100): array
    {
        try {
            $data = $this->database->getReference('sales')
                ->orderByKey()
                ->limitToLast($limit)
                ->getValue() ?? [];
            
            $formatted = [];
            foreach ($data as $key => $sale) {
                if ($userId && isset($sale['user_id']) && $sale['user_id'] !== $userId) {
                    continue;
                }
                $formatted[] = array_merge(['id' => $key], $sale);
            }

            // Sort by created_at DESC
            usort($formatted, function($a, $b) {
                $timeA = isset($a['created_at']) ? strtotime($a['created_at']) : 0;
                $timeB = isset($b['created_at']) ? strtotime($b['created_at']) : 0;
                return $timeB - $timeA;
            });

            return $formatted;
        } catch (Exception $e) {
            Log::error('Error fetching sales: ' . $e->getMessage());
            return [];
        }
    }

    // --- Expense Operations ---

    public function createExpense(array $data): string
    {
        try {
            $data['created_at'] = now()->toDateTimeString();
            $data['updated_at'] = now()->toDateTimeString();
            
            $ref = $this->database->getReference('expenses')->push($data);
            return $ref->getKey();
        } catch (Exception $e) {
            Log::error('Error creating expense: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Fetch all expenses. Always returns an array.
     */
    public function getAllExpenses(int $limit = 100): array
    {
        try {
            $data = $this->database->getReference('expenses')
                ->orderByKey()
                ->limitToLast($limit)
                ->getValue() ?? [];
            
            $formatted = [];
            foreach ($data as $key => $exp) {
                $formatted[] = array_merge(['id' => $key], $exp);
            }

            usort($formatted, function($a, $b) {
                $timeA = isset($a['created_at']) ? strtotime($a['created_at']) : 0;
                $timeB = isset($b['created_at']) ? strtotime($b['created_at']) : 0;
                return $timeB - $timeA;
            });

            return $formatted;
        } catch (Exception $e) {
            Log::error('Error fetching expenses: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Fetch all users. Always returns an array.
     */
    public function getAllUsers(): array
    {
        try {
            $data = $this->database->getReference('users')->getValue() ?? [];
            
            $formatted = [];
            foreach ($data as $key => $user) {
                $formatted[] = array_merge(['id' => $key], $user);
            }
            return $formatted;
        } catch (Exception $e) {
            Log::error('Error fetching users: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Fetch a single expense.
     */
    public function getExpense(string $id): ?array
    {
        try {
            $snapshot = $this->database->getReference('expenses/' . $id)->getSnapshot();
            if ($snapshot->exists()) {
                return array_merge(['id' => $id], $snapshot->getValue());
            }
            return null;
        } catch (Exception $e) {
            Log::error("Error fetching expense ({$id}): " . $e->getMessage());
            return null;
        }
    }

    /**
     * Update an expense.
     */
    public function updateExpense(string $id, array $data)
    {
        try {
            $data['updated_at'] = now()->toDateTimeString();
            $this->database->getReference('expenses/' . $id)->update($data);
            return true;
        } catch (Exception $e) {
            Log::error("Error updating expense ({$id}): " . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Delete an expense.
     */
    public function deleteExpense(string $id)
    {
        try {
            $this->database->getReference('expenses/' . $id)->remove();
            return true;
        } catch (Exception $e) {
            Log::error("Error deleting expense ({$id}): " . $e->getMessage());
            throw $e;
        }
    }
}
