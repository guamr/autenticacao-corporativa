<?php
    date_default_timezone_set("America/Sao_Paulo");
    $roles = require_once  __DIR__ . '/roles.php';

    session_start();

    $db = new mysqli('localhost', 'root', '', 'php');

    if ($db->connect_error) { 
        die('Não foi possível conectar no banco de dados devido a um erro!');
    }

    $createdDb = 'CREATE TABLE IF NOT EXISTS `registers` (`id` INT AUTO_INCREMENT PRIMARY KEY, `name` TEXT NOT NULL, `email` VARCHAR(500) UNIQUE NOT NULL, `password` VARCHAR(500) NOT NULL, `role` VARCHAR(255) NOT NULL, `active` BOOLEAN DEFAULT 1 NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP )';
    $db->query($createdDb);

    $selectAllDB = "SELECT * FROM registers";
    $query = $db->query($selectAllDB);
    $users = $query->fetch_all(MYSQLI_ASSOC); // usa nossa query para formatar em uma tabela[array] com organização ipairs (sequencial e dentro dela definicao pairs)

    function register (string $name, string $email, string $password, string $role): array {
        global $db, $users; 

        $email = strtolower($email);

        if (!isset($name) || strlen($name) < 1) {
            return ['success' => false, 'message' => 'Nome inválido para registro'];
        };
        if (!isset($email) || strlen($email) < 1) {
            return ['success' => false, 'message' => 'Email inválido para registro'];
        };
        if (!isset($password) || strlen($password) < 1) {
            return ['success' => false, 'message' => 'Senha inválida para registro'];
        };
        if (!isset($role) || strlen($role) < 1) {
            return ['success' => false, 'message' => 'Permissão inválida para registro'];
        };

        $emailHasRegister = function ($email) {
            global $users;
            return in_array(strtolower($email), array_column($users, 'email'), true);
        };

        if ($emailHasRegister($email)) {
            return ['success' => false, 'message' => "Email $email já registrado!"];
        };

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => "Email $email não válido!"];
        };

        if (strlen($password) < 8) {
            return ['success' => false, 'message' => "Senha curta para registro!"];
        };

        if (!isValidRole($role)) {
            return ['success' => false, 'message' => "Permissão $role não existente para registro!"];
        }

        
        try { // Executa o envio de dados pro banco de dados (isso que fiz acima é pra evitar SQL Injection)
            $passwordHash = password_hash($password, PASSWORD_ARGON2ID);
            $stmt = $db->prepare(
                "INSERT INTO `registers` (`name`, `email`, `password`, `role`)
                VALUES (?, ?, ?, ?)"
            ); // Preparando envio pro db
            $stmt->bind_param("ssss", $name, $email, $passwordHash, $role); // Adequa os valores a variavel pra inserir
            $stmt->execute();
            $stmt->close();
            $date = new DateTime();
            $users[] = [
                'id' => $db->insert_id,
                'name' => $name,
                'email' => $email,
                'password' => $passwordHash,
                'role' => $role,
                'active' => true, 
                'created_at' => $date->format("Y-m-d H:i:s"),
            ];
            return ['success' => true, 'message' => "Usuário registrado com sucesso!"];
        } catch (mysqli_sql_exception $e) {
            error_log($e->getMessage());
            return ['success' => false, 'message' => "Erro ao inserir o registro!"];
        }

    };


    function login (string $email, string $password): bool {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        };

        if (isAuthenticated()) { return false; }
        $email = strtolower($email);

        global $users;
        foreach ($users as $user) {
            
            if (strtolower($user['email']) === $email && boolval($user['active']) && password_verify($password, $user['password'])) { 
                session_regenerate_id(true);
                $_SESSION = [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => strtolower($user['email']),
                    'role' => $user['role'],
                    'logged_as' => time(), 
                ];
            
                return true;
            };
        };
        return false;
    }

    function logout (): bool {
        if (!isAuthenticated()) { return false; }
        $_SESSION = [];
        return session_destroy();
    }

    function getCurrentUserID (): int|bool {
        if (!isAuthenticated()) { return false; }
        return $_SESSION['id'];
    }

    function getUserIDByEmail($email): bool|int {
        global $users;
        $indexedUsers = array_column($users, 'id', 'email'); // Formata a tabela com email virando um index pra consulta mais simmples e id sendo o valor do email
        return $indexedUsers[strtolower($email)] ?? false;
    }

    function getCurrentUser(): array|false {
        if (!isAuthenticated()) { return false; }
        global $users;
        foreach ($users as $user) {
            if ($user['id'] === $_SESSION['id']) { 
                return sanitizeUser($user);
            };
        };
        return false;
    }

    function isAuthenticated(): bool {
        if (!isset($_SESSION['id'])) {
            return false;
        }

        $hasUser = getUserByID((int) $_SESSION['id']);

        if (!$hasUser || !(bool) $hasUser['user']['active']) {
            $_SESSION = [];
            session_destroy();
            return false;
        }

        return true;
    }

    function getAllUsers(): array {
        global $users;

        return array_map('sanitizeUser', $users);
    }

    function getUserByID(int $id): array|false {
        global $users;
        foreach ($users as $index => $user) {
            if ((int) $user['id'] === $id) { 
                return ["index" => $index, "user" => sanitizeUser($user)];
            };
        };
        return false;
    }

    function deactivateUser(int $id): bool {
        global $users, $db;
        echo "Pesquisando usuario $id <br>";
        $hasUser = getUserByID($id);
        
        if ($hasUser) {
            
            $index = $hasUser['index'];
            $user = $hasUser['user'];
            echo "pré print <br>";
            if (isset($users[$index]) && (int) $user['active'] !== 0) {
                try { 
                    $stmt = $db->prepare(
                        "UPDATE `registers` SET `active`= ? where `id` = ?"
                    ); 
                    $active = 0;
                    $stmt->bind_param("ii", $active, $user["id"]); 
                    $stmt->execute();
                    $affectedRows = $stmt->affected_rows;
                    $stmt->close();
                    if ($affectedRows > 0) {
                        $users[$index]['active'] = $active;
                        return true;                    
                    }
                } catch (mysqli_sql_exception $e) {
                    error_log($e->getMessage()); // mensagem pro console, debugando o erro se necessário.
                    return false;
                };
            };
        };
        return false;
    };

    function activateUser(int $id): bool {
        global $users, $db;
        $hasUser = getUserByID($id);
        if ($hasUser) {
            
            $index = $hasUser['index'];
            $user = $hasUser['user'];
            if (isset($users[$index]) && (int) $user['active'] !== 1) {
                try { 
                    $stmt = $db->prepare(
                        "UPDATE `registers` SET `active`= ? where `id` = ?"
                    ); 
                    $active = 1;
                    $stmt->bind_param("ii", $active, $user["id"]); 
                    $stmt->execute();
                    $affectedRows = $stmt->affected_rows;
                    $stmt->close();
                    if ($affectedRows > 0) {                
                        $users[$index]['active'] = $active;
                        return true;                    
                    }
                } catch (mysqli_sql_exception $e) {
                    error_log($e->getMessage()); // mensagem pro console, debugando o erro se necessário.
                    return false;
                };
            };
        };
        return false;
    };

    function changeUserName(int $id, string $newName): bool {
        global $users, $db;
        $hasUser = getUserByID($id);
        if ($hasUser) {
            $index = $hasUser['index'];
            $user = $hasUser['user'];
            if (isset($users[$index]) && strlen(trim($newName)) > 0 && ($user['name'] !== $newName)) {
                try { 
                    $stmt = $db->prepare(
                        "UPDATE `registers` SET `name`= ? where `id` = ?"
                    ); 
                    $stmt->bind_param("si", $newName, $user["id"]); 
                    $stmt->execute();
                    $affectedRows = $stmt->affected_rows;
                    $stmt->close();
                    if ($affectedRows > 0) {           
                        $users[$index]['name'] = $newName;
                        return true;                    
                    }
                } catch (mysqli_sql_exception $e) {
                    error_log($e->getMessage()); // mensagem pro console, debugando o erro se necessário.
                    return false;
                };
            };
        };
        return false;
    };

    function changeUserRole(int $id, string $newRole): bool {
        global $users, $db;
        $hasUser = getUserByID($id);
        if ($hasUser) {
            $index = $hasUser['index'];
            $user = $hasUser['user'];
            if (isset($users[$index]) && strlen(trim($newRole)) > 0 && isValidRole($newRole) && (string) $user['role'] !== $newRole) {
                try { 
                    $stmt = $db->prepare(
                        "UPDATE `registers` SET `role`= ? where `id` = ?"
                    ); 
                    $stmt->bind_param("si", $newRole, $user["id"]); 
                    $stmt->execute();
                    $affectedRows = $stmt->affected_rows;
                    $stmt->close();
                    if ($affectedRows > 0) {               
                        $users[$index]['role'] = $newRole;
                        return true;                    
                    }
                } catch (mysqli_sql_exception $e) {
                    error_log($e->getMessage()); // mensagem pro console, debugando o erro se necessário.
                    return false;
                };
            };
        };
        return false;
    };

    function sanitizeUser(array $user): array {
        unset($user['password']);
        return $user;
    }
