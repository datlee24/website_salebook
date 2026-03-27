<?php

class CommentModel
{
    public $conn;

    public function __construct()
    {
        $this->conn = connectDB();
    }

    public function getAll()
    {
        $sql = "SELECT * FROM comments";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getByBookId($bookId)
    {
        $sql = "SELECT c.*, u.full_name 
            FROM comments c
            LEFT JOIN users u ON c.user_id = u.user_id
            WHERE c.book_id = :book_id
            ORDER BY c.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':book_id', $bookId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addComment($user_id, $book_id, $comment_text)
    {
        $sql = "INSERT INTO comments (user_id, book_id, comment_text, created_at) VALUES (:user_id, :book_id, :comment_text, NOW())";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindParam(':book_id', $book_id, PDO::PARAM_INT);
        $stmt->bindParam(':comment_text', $comment_text);
        return $stmt->execute();
    }
}