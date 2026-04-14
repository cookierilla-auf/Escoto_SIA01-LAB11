<?php
// Require the Algolia autoload file 
require_once __DIR__ . '/vendor/autoload.php';

use Algolia\AlgoliaSearch\Api\SearchClient;

// Set up your Algolia Credentials
$appId = 'MO6EDVFSZR';
$apiKey = 'd49fc6704e3d5f3867c312cf57579c62'; // Write API Key
$indexName = 'movies';

// Set up your MySQL Credentials
$dbHost = 'localhost';
$dbUser = 'root'; 
$dbPass = '';     
$dbName = 'movies_db';

// Connect to Algolia
$client = SearchClient::create($appId, $apiKey);

// Connect to MySQL
$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Perform SELECT queries
$sql = "SELECT id, title, overview, genre, release_date, vote_average AS rating, poster_url FROM moviedb"; 
$result = $conn->query($sql);

$movies_array = [];

if ($result->num_rows > 0) {
    echo "Fetching records from MySQL...<br>";
    
    while($row = $result->fetch_assoc()) {
        $row['objectID'] = (string)$row['id']; 
        
        // THE FIX: Split the comma-separated string into a proper array
        // "Action, Sci-Fi" becomes ["Action", "Sci-Fi"]
        $row['genre'] = array_map('trim', explode(',', $row['genre'])); 
        
        $movies_array[] = $row;
    }
} else {
    die("No movies found in the database.");
}

// Push records to Algolia
try {
    echo "Syncing " . count($movies_array) . " movies to Algolia...<br>";
    $client->saveObjects($indexName, $movies_array);
    echo "<strong>Success! Data re-synced with correct genre formatting.</strong>";
} catch (Exception $e) {
    echo "Error syncing: " . $e->getMessage();
}

$conn->close();
?>