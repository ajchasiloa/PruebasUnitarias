<?php
use PHPUnit\Framework\TestCase;

require_once 'auth.php';

class AuthTest extends TestCase {
    private $conn;

    protected function setUp(): void {
        $this->conn = new mysqli('localhost', 'root', '', 'tech_store');
        $this->conn->query("DELETE FROM users");
        $this->conn->query("INSERT INTO users (username, password, role) VALUES ('testuser', '1234', 'admin')");
    }

    protected function tearDown(): void {
        $this->conn->close();
    }

    public function testLoginSuccess() {
        $user = login('testuser', '1234', $this->conn);
        $this->assertIsArray($user);
        $this->assertEquals('testuser', $user['username']);
    }

    public function testLoginFailWrongPassword() {
        $user = login('testuser', 'wrongpass', $this->conn);
        $this->assertFalse($user);
    }

    public function testLoginFailNonExistentUser() {
        $user = login('nouser', '1234', $this->conn);
        $this->assertFalse($user);
    }

    public function testLoginEmptyUsername() {
        $user = login('', '1234', $this->conn);
        $this->assertFalse($user);
    }

    public function testLoginEmptyPassword() {
        $user = login('testuser', '', $this->conn);
        $this->assertFalse($user);
    }
}
?>
