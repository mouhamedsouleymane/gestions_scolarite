<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionController extends Controller
{
    /**
     * Affiche la liste des rôles et permissions (RBAC - Role-Based Access Control)
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Récupère tous les rôles triés par nom
        $roles = Role::orderBy('name')->get();
        // Récupère toutes les permissions triées par nom
        $permissions = Permission::orderBy('name')->get();

        return view('admin.rbac.index', compact('roles', 'permissions'));
    }

    /**
     * Affiche le formulaire de création d'un nouveau rôle
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // Récupère toutes les permissions pour les afficher dans le formulaire
        $permissions = Permission::orderBy('name')->get();
        return view('admin.rbac.create', compact('permissions'));
    }

    /**
     * Stocke un nouveau rôle avec ses permissions
     *
     * @param Request $request Les données du formulaire
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Validation des données du formulaire
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:roles,name',
            'permissions' => 'array',
            'permissions.*' => 'string|exists:permissions,name',
        ]);

        // Création du rôle avec le guard 'web' (authentification web standard)
        $role = Role::create(['name' => $validated['name'], 'guard_name' => 'web']);

        // Synchronise les permissions avec le rôle (ajoute/supprime selon la sélection)
        $role->syncPermissions($validated['permissions'] ?? []);

        return redirect()->route('admin.rbac.index')->with('success', 'Rôle créé avec succès.');
    }

    /**
     * Affiche le formulaire d'édition d'un rôle existant
     *
     * @param Role $role Le rôle à éditer
     * @return \Illuminate\View\View
     */
    public function edit(Role $role)
    {
        // Récupère toutes les permissions disponibles
        $permissions = Permission::orderBy('name')->get();

        // Récupère les permissions actuelles du rôle sous forme de tableau de noms
        $rolePermissions = $role->permissions->pluck('name')->toArray();

        return view('admin.rbac.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    /**
     * Met à jour un rôle existant et ses permissions
     *
     * @param Request $request Les données du formulaire
     * @param Role $role Le rôle à mettre à jour
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Role $role)
    {
        // Validation avec exclusion du rôle actuel pour l'unicité du nom
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:roles,name,' . $role->id,
            'permissions' => 'array',
            'permissions.*' => 'string|exists:permissions,name',
        ]);

        // Met à jour le nom du rôle
        $role->update(['name' => $validated['name']]);

        // Synchronise les permissions (remplace complètement les permissions actuelles)
        $role->syncPermissions($validated['permissions'] ?? []);

        return redirect()->route('admin.rbac.index')->with('success', 'Rôle mis à jour.');
    }

    /**
     * Supprime un rôle
     *
     * @param Role $role Le rôle à supprimer
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Role $role)
    {
        // Empêche la suppression du rôle Admin pour des raisons de sécurité
        if ($role->name === 'Admin') {
            return back()->with('error', 'Le rôle Admin ne peut pas être supprimé.');
        }

        // Supprime le rôle (les permissions associées sont automatiquement supprimées)
        $role->delete();

        return back()->with('success', 'Rôle supprimé.');
    }
}