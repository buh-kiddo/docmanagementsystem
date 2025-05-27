<?php
require_once __DIR__ . '/Controller.php';
require_once __DIR__ . '/../models/Client.php';
require_once __DIR__ . '/../models/Document.php';
require_once __DIR__ . '/../models/AuditLog.php';
require_once __DIR__ . '/../includes/Auth.php';

/**
 * Client Controller
 * Handles client management operations
 */
class ClientController extends Controller {
    private $clientModel;
    private $documentModel;
    private $auditLogModel;
    
    /**
     * Constructor
     */
    public function __construct() {
        $this->clientModel = new Client();
        $this->documentModel = new Document();
        $this->auditLogModel = new AuditLog();
    }
    
    /**
     * List all clients
     */
    public function index() {
        Auth::requireLogin();
        
        $companyId = Auth::getCompanyId();
        
        // Get clients for the current company
        $clients = $this->clientModel->getClientsByCompany($companyId);
        
        return $this->render('clients/index', [
            'clients' => $clients,
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Show client creation form
     */
    public function create() {
        Auth::requireLogin();
        
        return $this->render('clients/create', [
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Store a new client
     */
    public function store() {
        Auth::requireLogin();
        
        $companyId = Auth::getCompanyId();
        
        // Validate form data
        $name = $_POST['name'] ?? '';
        $contactPerson = $_POST['contact_person'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $address = $_POST['address'] ?? '';
        $taxNumber = $_POST['tax_number'] ?? '';
        $notes = $_POST['notes'] ?? '';
        
        $errors = $this->validate([
            'name' => $name,
            'email' => $email
        ], [
            'name' => 'required',
            'email' => 'email'
        ]);
        
        if (!empty($errors)) {
            $this->setFlash('error', 'Please correct the errors in the form');
            $this->setFlash('errors', $errors);
            $this->redirect('/clients/create.php');
        }
        
        // Create client
        $clientData = [
            'company_id' => $companyId,
            'name' => $name,
            'contact_person' => $contactPerson,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'tax_number' => $taxNumber,
            'notes' => $notes
        ];
        
        $clientId = $this->clientModel->create($clientData);
        
        if ($clientId) {
            // Log the action
            $this->auditLogModel->logAction(
                Auth::getUserId(),
                'create',
                'client',
                $clientId,
                'Created client: ' . $name
            );
            
            $this->setFlash('success', 'Client created successfully');
            $this->redirect('/clients/view.php?id=' . $clientId);
        } else {
            $this->setFlash('error', 'Failed to create client');
            $this->redirect('/clients/create.php');
        }
    }
    
    /**
     * Show client details
     */
    public function view($id) {
        Auth::requireLogin();
        
        $client = $this->clientModel->getClientWithStats($id);
        
        if (!$client) {
            $this->setFlash('error', 'Client not found');
            $this->redirect('/clients/index.php');
        }
        
        // Check if client belongs to the same company
        if ($client['company_id'] != Auth::getCompanyId() && !Auth::isAdmin()) {
            $this->setFlash('error', 'You do not have permission to view this client');
            $this->redirect('/clients/index.php');
        }
        
        // Get documents for this client using the proper method
        $documents = $this->documentModel->getDocumentsByClient(
            $id,
            Auth::getCompanyId(),
            'created_at DESC'
        );
        
        return $this->render('clients/view', [
            'client' => $client,
            'documents' => array_slice($documents, 0, 10), // Show only the 10 most recent documents
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Show client edit form
     */
    public function edit($id) {
        Auth::requireLogin();
        
        $client = $this->clientModel->find($id);
        
        if (!$client) {
            $this->setFlash('error', 'Client not found');
            $this->redirect('/clients/index.php');
        }
        
        // Check if client belongs to the same company
        if ($client['company_id'] != Auth::getCompanyId() && !Auth::isAdmin()) {
            $this->setFlash('error', 'You do not have permission to edit this client');
            $this->redirect('/clients/index.php');
        }
        
        return $this->render('clients/edit', [
            'client' => $client,
            'flash' => $this->getFlash()
        ]);
    }
    
    /**
     * Update a client
     */
    public function update($id) {
        Auth::requireLogin();
        
        $client = $this->clientModel->find($id);
        
        if (!$client) {
            $this->setFlash('error', 'Client not found');
            $this->redirect('/clients/index.php');
        }
        
        // Check if client belongs to the same company
        if ($client['company_id'] != Auth::getCompanyId() && !Auth::isAdmin()) {
            $this->setFlash('error', 'You do not have permission to edit this client');
            $this->redirect('/clients/index.php');
        }
        
        // Validate form data
        $name = $_POST['name'] ?? '';
        $contactPerson = $_POST['contact_person'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $address = $_POST['address'] ?? '';
        $taxNumber = $_POST['tax_number'] ?? '';
        $notes = $_POST['notes'] ?? '';
        
        $errors = $this->validate([
            'name' => $name,
            'email' => $email
        ], [
            'name' => 'required',
            'email' => 'email'
        ]);
        
        if (!empty($errors)) {
            $this->setFlash('error', 'Please correct the errors in the form');
            $this->setFlash('errors', $errors);
            $this->redirect('/clients/edit.php?id=' . $id);
        }
        
        // Update client
        $clientData = [
            'name' => $name,
            'contact_person' => $contactPerson,
            'email' => $email,
            'phone' => $phone,
            'address' => $address,
            'tax_number' => $taxNumber,
            'notes' => $notes
        ];
        
        $success = $this->clientModel->update($id, $clientData);
        
        if ($success) {
            // Log the action
            $this->auditLogModel->logAction(
                Auth::getUserId(),
                'update',
                'client',
                $id,
                'Updated client: ' . $name
            );
            
            $this->setFlash('success', 'Client updated successfully');
            $this->redirect('/clients/view.php?id=' . $id);
        } else {
            $this->setFlash('error', 'Failed to update client');
            $this->redirect('/clients/edit.php?id=' . $id);
        }
    }
    
    /**
     * Delete a client
     */
    public function delete($id) {
        Auth::requireLogin();
        
        $client = $this->clientModel->find($id);
        
        if (!$client) {
            $this->setFlash('error', 'Client not found');
            $this->redirect('/clients/index.php');
        }
        
        // Only admins and managers can delete clients
        if (!Auth::isAdmin() && !Auth::isManager()) {
            $this->setFlash('error', 'You do not have permission to delete this client');
            $this->redirect('/clients/index.php');
        }
        
        // Managers can only delete clients from their own company
        if (Auth::isManager() && $client['company_id'] != Auth::getCompanyId()) {
            $this->setFlash('error', 'You do not have permission to delete this client');
            $this->redirect('/clients/index.php');
        }
        
        // Check if client has documents
        $documents = $this->documentModel->getDocumentsByCompany(
            Auth::getCompanyId(),
            null,
            null,
            $id
        );
        
        if (!empty($documents)) {
            $this->setFlash('error', 'Cannot delete client with associated documents');
            $this->redirect('/clients/view.php?id=' . $id);
        }
        
        $success = $this->clientModel->delete($id);
        
        if ($success) {
            // Log the action
            $this->auditLogModel->logAction(
                Auth::getUserId(),
                'delete',
                'client',
                $id,
                'Deleted client: ' . $client['name']
            );
            
            $this->setFlash('success', 'Client deleted successfully');
        } else {
            $this->setFlash('error', 'Failed to delete client');
        }
        
        $this->redirect('/clients/index.php');
    }
    
    /**
     * Search clients (AJAX)
     */
    public function search() {
        Auth::requireLogin();
        
        $companyId = Auth::getCompanyId();
        $searchTerm = $_GET['term'] ?? '';
        
        if (empty($searchTerm)) {
            $this->json([]);
        }
        
        $clients = $this->clientModel->searchClients($companyId, $searchTerm);
        
        // Format for select2
        $results = array_map(function($client) {
            return [
                'id' => $client['id'],
                'text' => $client['name'] . ' (' . $client['email'] . ')'
            ];
        }, $clients);
        
        $this->json(['results' => $results]);
    }
}
