<?php
// ticketModel.php

// Class to handle ticket-related operations
class ticketModel {
    private $dbconnect;

    public function __construct($dbconnect) {
        $this->dbconnect = $dbconnect;
    }

    // Fetch all tickets
    public function getAllTickets() {
        $query = pg_query($this->dbconnect, 'SELECT * FROM tickets');
        return pg_fetch_all($query);
    }  

    // Create ticket
    public function createTicket($title, $requestorId, $description, $impact, $assetId, $extraContact) {
        $query = pg_query_params($this->dbconnect,
            'INSERT INTO tickets (title, requestor_id, description, impact, asset_id, extra_contact, status)
            VALUES ($1, $2, $3, $4, $5, $6, \'open\')
            RETURNING ticket_id',
            [$title, $requestorId, $description, $impact, $assetId ?: null, $extraContact ?: null]);

        if ($query === false) {
            return $query != false;
        }

        $row = pg_fetch_assoc($query);
        return $row['ticket_id'];
    }   

        // Fetch all tickets with requestor names and job title
    public function getAllWithTicketsWithRequestor() {
        $query = pg_query($this->dbconnect,
            'SELECT t.*, CONCAT(u.first_name, \' \',u.last_name) AS requestor_name
                FROM tickets t
                LEFT JOIN users u ON t.requestor_id = u.user_id');
        return pg_fetch_all($query);
    }   

    // Fetch tickets by id
    public function getTicketById($ticket_id) {
        $query = pg_query_params($this->dbconnect,'SELECT * FROM tickets WHERE ticket_id = $1', array($ticket_id));
        return pg_fetch_assoc($query);
    }
    
    // Fetch tickets by status
    public function getTicketsByStatus($status) {
        $query = pg_query_params($this->dbconnect, 'SELECT * FROM tickets WHERE status = $1', array($status));
        return pg_fetch_all($query);
    }

    // Fetch tickets by requestor (user_id)
    public function getTicketByRequestorId($requestorId) {
        $query = pg_query_params($this->dbconnect, 'SELECT * FROM tickets WHERE requestor_id = $1', array($requestorId));
        return pg_fetch_assoc($query);
    }   
}
?>