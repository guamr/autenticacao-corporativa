<?php

    require_once  __DIR__ . '/users.php';


    $rolesExists = [
        "Administrador",
        "Gestor",
        "Funcionário",
    ];
    /*
    Permissões existentes:
    users.list			
    users.create			
    users.edit			
    users.deactivate			
    users.activate			
    users.change_role			
    reports.view			
    reports.export			
    indicators.view			
    indicators.edit			
    audit.view			
    profile.view
    */

    $rolesAllowed = [
        "Administrador" => [ 
            "users.list" => true,
            "users.create" => true,
            "users.edit" => true,
            "users.deactivate" => true,
            "users.activate" => true,
            "users.change_role" => true,
            "reports.view" => true,
            "reports.export" => true,
            "indicators.view" => true,
            "indicators.edit" => true,
            "audit.view" => true,
            "profile.view" => true,
        ],
        "Gestor" => [
            "users.list" => true,
            "users.create" => false,
            "users.edit" => false,
            "users.deactivate" => false,
            "users.activate" => false,
            "users.change_role" => false,
            "reports.view" => true,
            "reports.export" => true,
            "indicators.view" => true,
            "indicators.edit" => false,
            "audit.view" => false,
            "profile.view" => true,
        ],
        "Funcionário" => [
            "users.list" => true,
            "users.create" => false,
            "users.edit" => false,
            "users.deactivate" => false,
            "users.activate" => false,
            "users.change_role" => false,
            "reports.view" => false,
            "reports.export" => false,
            "indicators.view" => false,
            "indicators.edit" => false,
            "audit.view" => false,
            "profile.view" => true,
        ],
    ];

    function isValidRole (string $role): bool {
        global $rolesExists;

        return in_array($role, $rolesExists, true);
    };

    function getAllRules (): array {
        global $rolesExists; 
        return $rolesExists;
    };

    function getRolePermissions(string $role): array {
        global $rolesAllowed;
        if (isValidRole($role) && $rolesAllowed[$role]) {
            return $rolesAllowed[$role];
        } else {
            return [];
        };
    }

    function hasPermission(string $permission): bool {
        if (!isAuthenticated()) {return false;};
        global $rolesAllowed;
        $role = getCurrentUserRole();
        if (isValidRole($role) && isset($rolesAllowed[$role][$permission]) ) {
            return $rolesAllowed[$role][$permission];
        } else {
            return false;
        };
    }

    function getCurrentUserRole(): string|false { 
        if (!isAuthenticated()) {return false;};
        $user = getCurrentUser();
        if ($user) { 
            return (isValidRole($user['role']) ? $user['role'] : false);
        };
        return false;
    }

    function hasRole(string $role): bool {
        if (!isAuthenticated()) {return false;};
        if (!isValidRole($role)) {return false;};
        if (getCurrentUserRole() && $role === getCurrentUserRole()) {
            return true;
        };
        return false;
    }   
