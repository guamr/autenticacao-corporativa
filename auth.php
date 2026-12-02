<?php
    $usersFile = require_once  __DIR__ . '/users.php';

    if ($_SERVER['REQUEST_METHOD'] !== "POST") {
        header("Allow: POST");
        http_response_code(405);
        exit("Método não permitido!");
    }

    $action = $_POST['action'] ?? null;
    if (!is_string($action)) {
        http_response_code(400);
        exit("Ação inválida!");
    }

    if ($action === "login") {
        if (isAuthenticated()) {
            header("Location: dashboard.php"); 
            exit();
        };

        $email = $_POST['email'] ?? null;
        $password = $_POST['password'] ?? null;

        if (!is_string($email) || !is_string($password)) {
            http_response_code(400);
            exit("Requisição inválida!");
        }

        if (login($email, $password)) {
            header("Location: dashboard.php", true, 303);
            exit();
        } else {
            http_response_code(401);
            exit("Credenciais inválidas!");
        }

    } else if ($action === "register") {
        if (isAuthenticated()) {
            header("Location: dashboard.php"); 
            exit();
        };

        $name = $_POST['name'] ?? null;
        $email = $_POST['email'] ?? null;
        $password = $_POST['password'] ?? null;
        $role = $_POST['role'] ?? null;

        if (!is_string($name) ||!is_string($email) ||!is_string($password) ||!is_string($role)) {
            http_response_code(400);
            exit("Requisição inválida!");
        }

        $register = register($name, $email, $password, $role);

        if ($register['success']) {
            if (login($email, $password)) {
                header("Location: dashboard.php", true, 303);
                exit();
            }
            http_response_code(201);
            exit("Conta criada! Realize o login.");
        } else {
            http_response_code(400);
            exit(htmlspecialchars($register['message']));
        }

    } else if ($action === "logout") { 
        error_log("Executando logout");
        if (logout()) {
            header("Location: index.php", true, 303);
            exit();
        } else {
            http_response_code(400);
            exit("Não foi possível realizar o logout!");
        }
    } else {
        http_response_code(400);
        exit("Ação inexistente!");
    }