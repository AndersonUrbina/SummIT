<?php
// assetModel.php

// Class to handle asset-related operations
class assetModel {

    //Define connector
    private $dbconnect;

    public function __construct($dbconnect){
        $this->dbconnect = $dbconnect;
    }

    // Fetch all assets
    public function getAllAssets(){
        $query = pg_query($this->dbconnect, 'SELECT * FROM assets');
        return pg_fetch_all($query);
    }

    //Fetch all assets with manufacturer names and assigned user names
    public function getAllAssetsWithDetails() {
        $query = pg_query($this->dbconnect,
            'SELECT a.*, m.manufacturer_name AS manufacturer_name,
                CONCAT(u.first_name, \' \', u.last_name) AS assigned_user_name
                FROM assets a
                LEFT JOIN manufacturers m ON a.manufacturer_id = m.manufacturer_id
                LEFT JOIN users u ON a.assigned_to_user_id = u.user_id');
        return pg_fetch_all($query);
    }

    // Fetch assets by id
    public function getAssetById($asset_id){
        $query = pg_query_params($this->dbconnect,'SELECT * FROM assets WHERE asset_id = $1', array($asset_id));
        return pg_fetch_assoc($query);
    }

    // Fetch assets by name
    public function getAssetByName($asset_name){
        $query = pg_query_params($this->dbconnect,'SELECT * FROM assets WHERE (asset_name LIKE $1)', array($asset_name));
        return pg_fetch_assoc($query);
    }

    // Fetch assets by manufacturer
    public function getAssetsByManufacturer($manufacturer){
        $query = pg_query_params($this->dbconnect,'SELECT * FROM assets WHERE manufacturer_id = $1', array($manufacturer));
        return pg_fetch_assoc($query);
    }

    // Fetch assets by status
    public function getAssetByStatus($status){
        $query = pg_query_params($this->dbconnect,'SELECT * FROM assets WHERE status = $1', array($status));
        return pg_fetch_assoc($query);
    }

    // Fetch assets by assigned_to_user_id
    public function getAssetByAssignedToUserId($assignedToUserId){
        $query = pg_query_params($this->dbconnect,'SELECT * FROM assets WHERE assigned_to_user_id = $1', array($assignedToUserId));
        return pg_fetch_assoc($query);
    }

    // Fetch assets by created_at date
    public function getAssetByCreatedAt($createdAt){
        $query = pg_query_params($this->dbconnect,'SELECT * FROM assets WHERE created_at = $1', array($createdAt));
        return pg_fetch_assoc($query);
    }

    // Create a new asset
    public function createAsset($asset_name, $name_tag, $manufacturer_id, $asset_model, $assigned_to_user_id, $status) {
    $query = pg_query_params($this->dbconnect,
        'INSERT INTO assets (asset_name, name_tag, manufacturer_id, asset_model, assigned_to_user_id, status)
         VALUES ($1, $2, $3, $4, $5, $6)
         RETURNING asset_id',
        [$asset_name, $name_tag, $manufacturer_id, $asset_model, $assigned_to_user_id, $status]);

    $row = pg_fetch_assoc($query);
    return $row ? $row['asset_id'] : null;
    }   
}
?>