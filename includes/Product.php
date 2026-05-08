<?php
/**
 * Product Class
 * Handles all product and bidding operations
 */

class Product
{

    /**
     * Create new product listing
     * @param array $data Product data
     * @return bool|int Product ID on success
     */
    public static function create($data)
    {
        try {
            $startTs = strtotime((string) ($data['start_date'] ?? ''));
            $endTs = strtotime((string) ($data['end_date'] ?? ''));
            if ($startTs === false || $endTs === false) {
                throw new Exception("Invalid auction start/end date-time");
            }

            $startDate = date('Y-m-d H:i:s', $startTs);
            $endDate = date('Y-m-d H:i:s', $endTs);

            $sql = "INSERT INTO Product (
                    ProductName,
                    CatagoryName,
                    UserName,
                    Price,
                    InitialPrice,
                    Description,
                    ProductStatus,
                    Quantity,
                    StartDate,
                    EndDate,
                    Image
                ) VALUES (
                    :product_name,
                    :category,
                    :username,
                    :price,
                    :initial_price,
                    :description,
                    'No',
                    :quantity,
                    :start_date,
                    :end_date,
                    :image
                )";

            $params = [
                ':product_name' => $data['product_name'],
                ':category' => $data['category'],
                ':username' => $data['username'],
                ':price' => $data['initial_price'],   // current bid price
                ':initial_price' => $data['initial_price'],   // starting price
                ':description' => $data['description'],
                ':quantity' => $data['quantity'] ?? 1,
                ':start_date' => $startDate,
                ':end_date' => $endDate,
                ':image' => $data['image'] ?? null
            ];

            executeQuery($sql, $params);
            return (int) lastInsertId();

        } catch (Exception $e) {
            error_log("Create Product Error: " . $e->getMessage());
            return false;
        }
    }


    /**
     * Get all active products
     * @param string|null $category Filter by category
     * @param int $limit
     * @param int $offset
     * @return array
     */
    public static function getActiveProducts($category = null, $limit = 12, $offset = 0, $sort = 'newest')
    {
        try {
            $orderBy = 'p.PostedDate DESC';
            switch ($sort) {
                case 'price_asc':
                    $orderBy = 'p.Price ASC';
                    break;
                case 'price_desc':
                    $orderBy = 'p.Price DESC';
                    break;
                case 'ending_soon':
                    $orderBy = 'p.EndDate ASC';
                    break;
                default:
                    $orderBy = 'p.PostedDate DESC';
                    break;
            }

            if ($category) {
                $sql = "SELECT p.*, u.Name as SellerName, u.Email as SellerEmail 
                        FROM Product p 
                        INNER JOIN User u ON p.UserName = u.UserName 
                        WHERE p.ProductStatus = 'No' AND p.CatagoryName = :category 
                              AND p.EndDate >= NOW() AND u.Status = 'Active'
                        ORDER BY {$orderBy} 
                        LIMIT :limit OFFSET :offset";
                $params = [':category' => $category, ':limit' => $limit, ':offset' => $offset];
            } else {
                $sql = "SELECT p.*, u.Name as SellerName, u.Email as SellerEmail 
                        FROM Product p 
                        INNER JOIN User u ON p.UserName = u.UserName 
                        WHERE p.ProductStatus = 'No' AND p.EndDate >= NOW() AND u.Status = 'Active'
                        ORDER BY {$orderBy} 
                        LIMIT :limit OFFSET :offset";
                $params = [':limit' => $limit, ':offset' => $offset];
            }

            $stmt = getDB()->prepare($sql);
            foreach ($params as $key => $value) {
                $type = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
                $stmt->bindValue($key, $value, $type);
            }
            $stmt->execute();
            return $stmt->fetchAll();

        } catch (Exception $e) {
            error_log("Get Active Products Error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get product by ID
     * @param int $productId
     * @return array|false
     */
    public static function getById($productId)
    {
        $sql = "SELECT p.*, u.Name as SellerName, u.Email as SellerEmail, u.Phone as SellerPhone 
                FROM Product p 
                INNER JOIN User u ON p.UserName = u.UserName 
                WHERE p.ProductID = :product_id";
        return fetchOne($sql, [':product_id' => $productId]);
    }

    /**
     * Search products
     * @param string $searchTerm
     * @return array
     */
    public static function search($searchTerm)
    {
        $sql = "SELECT p.*, u.Name AS SellerName
                FROM `Product` p
                INNER JOIN `User` u ON p.UserName = u.UserName
                WHERE p.ProductStatus = 'No'
                  AND p.EndDate >= NOW()
                  AND (
                      p.ProductName LIKE :search1
                      OR p.Description LIKE :search2
                      OR p.CatagoryName LIKE :search3
                  )
                ORDER BY p.PostedDate DESC";

        $like = '%' . $searchTerm . '%';
        return fetchAll($sql, [
            ':search1' => $like,
            ':search2' => $like,
            ':search3' => $like
        ]);
    }

    public static function placeBid($productId, $bidderUsername, $bidAmount)
    {
        try {
            $sql = "CALL PlaceBid(:product_id, :bidder, :amount, @p_Success, @p_Message)";
            executeQuery($sql, [
                ':product_id' => $productId,
                ':bidder' => $bidderUsername,
                ':amount' => $bidAmount
            ]);

            $result = fetchOne("SELECT @p_Success AS success, @p_Message AS message");

            if ($result && $result['success']) {
                return true;
            } else {
                return $result['message'] ?? 'Failed to place bid due to database error.';
            }

        } catch (Exception $e) {
            error_log("Place Bid SP Exception: " . $e->getMessage());
            return 'An unexpected system error occurred.';
        }
    }

    /**
     * Get user's posted products
     * @param string $username
     * @param string|null $category
     * @return array
     */
    public static function getUserProducts($username, $category = null)
    {
        if ($category) {
            $sql = "SELECT * FROM Product 
                    WHERE UserName = :username AND CatagoryName = :category 
                    ORDER BY PostedDate DESC";
            return fetchAll($sql, [':username' => $username, ':category' => $category]);
        } else {
            $sql = "SELECT * FROM Product 
                    WHERE UserName = :username 
                    ORDER BY PostedDate DESC";
            return fetchAll($sql, [':username' => $username]);
        }
    }

    /**
     * Get user's active bids
     * @param string $username
     * @return array
     */
    public static function getUserBids($username)
    {
        try {
            $sql = "SELECT 
                        p.*, 
                        u.Name as SellerName,
                        (SELECT MAX(BidAmount) FROM BidHistory WHERE ProductID = p.ProductID AND BidderUserName = :bidder) as MyBidAmount,
                        CASE 
                            WHEN p.ProductStatus = 'Yes' AND p.Buyer = :buyer0 AND COALESCE(p.PaymentStatus, 'Pending') = 'Paid' THEN 'paid'
                            WHEN p.ProductStatus = 'Yes' AND p.Buyer = :buyer1 THEN 'won'
                            WHEN p.ProductStatus = 'Yes' AND p.Buyer != :buyer2 THEN 'lost'
                            WHEN p.ProductStatus = 'No' AND p.Buyer = :buyer3 THEN 'active'
                            ELSE 'outbid'
                        END as bid_status
                    FROM Product p 
                    INNER JOIN User u ON p.UserName = u.UserName 
                    WHERE EXISTS (
                        SELECT 1 FROM BidHistory WHERE ProductID = p.ProductID AND BidderUserName = :bidder2
                    )
                    ORDER BY p.ProductStatus ASC, p.EndDate DESC";
            
            $db = getDB();
            $stmt = $db->prepare($sql);
            $stmt->execute([
                ':bidder' => $username,
                ':bidder2' => $username,
                ':buyer0' => $username,
                ':buyer1' => $username,
                ':buyer2' => $username,
                ':buyer3' => $username
            ]);
            return $stmt->fetchAll();
        } catch (Exception $e) {
            error_log("Get User Bids Error: " . $e->getMessage());
            return [];
        }
    }

    public static function markAsSold($productId)
    {
        try {
            // Check state before applying to prevent duplicate emails
            $productBefore = self::getById($productId);
            if (!$productBefore || $productBefore['ProductStatus'] === 'Yes') {
                return true; // Already sold or doesn't exist
            }

            // Expired auctions without a bidder should stay expired, not sold.
            if (empty($productBefore['Buyer']) || $productBefore['Buyer'] === 'Null') {
                return true;
            }

            // Call stored procedure which handles locking, updating, and DB notifications
            $sql = "CALL MarkProductSold(:product_id, @p_Success, @p_Message)";
            executeQuery($sql, [':product_id' => $productId]);

            $result = fetchOne("SELECT @p_Success AS success, @p_Message AS message");

            if ($result && $result['success']) {
                // Re-fetch product to get the final buyer for email
                $productAfter = self::getById($productId);
                
                // Send winner email to the registered address
                if (!empty($productAfter['Buyer']) && $productAfter['Buyer'] !== 'Null') {
                    $buyer = User::getByUsername($productAfter['Buyer']);
                    if ($buyer && !empty($buyer['Email']) && isValidEmail($buyer['Email'])) {
                        $winnerName = htmlspecialchars($buyer['Name'] ?? $productAfter['Buyer'], ENT_QUOTES, 'UTF-8');
                        $productName = htmlspecialchars($productAfter['ProductName'], ENT_QUOTES, 'UTF-8');
                        $winAmount = formatCurrency((float) $productAfter['Price']);
                        $endDate = formatDate($productAfter['EndDate']);
                        $subject = "Auction Result - You Won \"{$productAfter['ProductName']}\"";

                        $html = "
                        <html>
                        <head><title>Auction Won</title></head>
                        <body>
                            <div style='font-family: Arial, sans-serif; max-width: 640px; margin: 0 auto; padding: 20px; border: 1px solid #e2e2e2; border-radius: 8px;'>
                                <h2 style='color: #0d6efd; margin-top: 0;'>Congratulations, {$winnerName}!</h2>
                                <p>You have won the auction for <strong>{$productName}</strong>.</p>
                                <p><strong>Winning Bid:</strong> {$winAmount}<br>
                                   <strong>Auction End Date:</strong> {$endDate}</p>
                                <p>Please log in to your account to view details and complete any pending payment steps.</p>
                                <hr style='border: 0; border-top: 1px solid #eee; margin: 20px 0;'>
                                <p style='font-size: 12px; color: #888; margin: 0;'>This is an automated message from " . SITE_NAME . ".</p>
                            </div>
                        </body>
                        </html>";

                        if (!sendHtmlEmail($buyer['Email'], $subject, $html)) {
                            error_log("Winner email send failed for ProductID {$productId}, Buyer {$productAfter['Buyer']}");
                        }
                    }
                }
                return true;
            }

            error_log("Mark As Sold SP Error: " . ($result['message'] ?? 'Unknown error'));
            return false;

        } catch (Exception $e) {
            error_log("Mark As Sold SP Exception: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Finalize expired auctions in small batches.
     * @param int $limit
     * @return int Number of auctions finalized
     */
    public static function finalizeExpiredAuctions($limit = 50)
    {
        try {
            $limit = max(1, (int) $limit);

            $sql = "SELECT ProductID 
                    FROM Product 
                    WHERE ProductStatus = 'No'
                      AND EndDate < NOW()
                      AND Buyer IS NOT NULL
                      AND Buyer != 'Null'
                    ORDER BY EndDate ASC
                    LIMIT :limit";
            $stmt = getDB()->prepare($sql);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            $products = $stmt->fetchAll();

            $finalized = 0;
            foreach ($products as $row) {
                if (self::markAsSold((int) $row['ProductID'])) {
                    $finalized++;
                }
            }

            return $finalized;
        } catch (Exception $e) {
            error_log("Finalize Expired Auctions Error: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Delete product
     * @param int $productId
     * @param string $username (for authorization)
     * @return bool
     */
    public static function delete($productId, $username = null, $allowAdmin = false)
    {
        try {
            // Verify ownership
            $product = self::getById($productId);
            if (!$product) {
                return false;
            }

            if (!$allowAdmin && (!$username || $product['UserName'] !== $username)) {
                return false;
            }

            // Delete product image
            if (!empty($product['Image'])) {
                deleteFile($product['Image']);
            }

            // Delete product
            $sql = "DELETE FROM Product WHERE ProductID = :product_id";
            executeQuery($sql, [':product_id' => $productId]);

            return true;

        } catch (Exception $e) {
            error_log("Delete Product Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Get sold products
     * @return array
     */
    public static function getSoldProducts()
    {
        $sql = "SELECT p.*, u.Name as SellerName, ub.Name as BuyerName 
                FROM Product p 
                INNER JOIN User u ON p.UserName = u.UserName 
                LEFT JOIN User ub ON p.Buyer = ub.UserName 
                WHERE p.ProductStatus = 'Yes' 
                ORDER BY p.UpdatedDate DESC";
        return fetchAll($sql);
    }

    /**
     * Get products count by status
     * @return array
     */
    public static function getProductStats()
    {
        $sql = "SELECT 
                    COUNT(CASE WHEN ProductStatus = 'No' THEN 1 END) as active_products,
                    COUNT(CASE WHEN ProductStatus = 'Yes' THEN 1 END) as sold_products,
                    COUNT(*) as total_products
                FROM Product";
        return fetchOne($sql);
    }

    /**
     * Get bid history for a product
     * @param int $productId
     * @return array
     */
    public static function getBidHistory($productId)
    {
        $sql = "SELECT bh.*, u.Name as BidderName 
                FROM BidHistory bh 
                INNER JOIN User u ON bh.BidderUserName = u.UserName 
                WHERE bh.ProductID = :product_id 
                ORDER BY bh.BidDate DESC";
        return fetchAll($sql, [':product_id' => $productId]);
    }
    /**
     * Get all products (Admin)
     * @return array
     */
    public static function getAll()
    {
        $sql = "SELECT p.*, u.Name AS SellerName
            FROM Product p
            INNER JOIN User u ON p.UserName = u.UserName
            ORDER BY p.PostedDate DESC";
        return fetchAll($sql);
    }

}
