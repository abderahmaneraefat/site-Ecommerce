<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products</title>
    <style>
        body {
            display: flex;
            justify-content: space-between;
            padding: 50px;
        }
        

        .container {
            display: flex;
            flex-direction: row-reverse; /* Change la direction des éléments */
            flex-wrap: wrap;
            justify-content: space-between;
            width: 100%;
        }

        .sidebar {
            order: 2; /* Change l'ordre d'affichage */
            flex: 0 0 250px;
            padding: 10px;
            background-color: #f4f4f4;
            border-right: 1px solid #ddd;
            border-radius: 10px;
        }

        .products {
            order: 1; /* Change l'ordre d'affichage */
            flex: 1;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-around;
        }
        /* Ajoutez ces styles à votre feuille de style CSS existante */

.product {
    flex: 1 1 calc(25% - 20px);
    margin: 10px;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    box-sizing: border-box;
    text-align: center;
    height: 300px;
    width: calc(25% - 20px);
    overflow: hidden;
}

.product img {
    max-width: 100%;
    height: auto;
    border-bottom: 1px solid #ddd;
}

.product h3 {
    margin-top: 0;
    margin-bottom: 10px;
    font-size: 18px;
    font-weight: bold;
}

.product p {
    margin-bottom: 0;
}

.product button {
    display: block;
    width: 100%;
    padding: 8px;
    background-color: #007bff;
    color: #fff;
    border: none;
    border-radius: 3px;
    cursor: pointer;
}

.product button:hover {
    background-color: #0056b3;
}


        .product {
            flex: 1 1 calc(25% - 20px);
            margin: 10px;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
            text-align: center;
            height: 300px;
            width: calc(25% - 20px);
        }

        .product img {
            max-width: 100%;
            max-height: 190px;
            margin-bottom: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .filter {
            margin-bottom: 20px;
        }

        .filter h3 {
            margin-top: 0;
            margin-bottom: 10px;
            font-size: 16px;
            font-weight: bold;
        }

        .filter label {
            display: block;
            margin-bottom: 5px;
        }

        .filter input[type="number"],
        .filter select {
            width: 100%;
            padding: 5px;
            margin-bottom: 10px;
            box-sizing: border-box;
        }

        .filter button {
            width: 100%;
            padding: 8px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }

        .filter button:hover {
            background-color: #0056b3;
        }

        .filter label.radio {
            display: inline-block;
            margin-right: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="sidebar">
            <div class="filter">
                <h3>Filtrer par prix</h3>
                <form method="post">
                    <label for="priceSort">Trier par prix:</label>
                    <select id="priceSort" name="priceSort">
                        <option value="asc">Croissant</option>
                        <option value="desc">Décroissant</option>
                    </select>
                    <button type="submit">Filtrer</button>
                </form>
            </div>
            <div class="filter">
                <h3>Filtrer par catégorie</h3>
                <form method="post">
                    <label for="category">Catégorie:</label>
                    <select id="category" name="category">
                        <option value="1">Catégorie 1</option>
                        <option value="2">Catégorie 2</option>
                        <option value="3">Catégorie 3</option>
                        <!-- Ajoutez d'autres options selon vos besoins -->
                    </select>
                    <button type="submit">Filtrer</button>
                </form>
            </div>
            <div class="filter">
                <h3>Filtrer par disponibilité</h3>
                <form method="post">
                    <label for="availability">Disponibilité:</label>
                    <select id="availability" name="availability">
                        <option value="1">Disponible</option>
                        <option value="0">Non disponible</option>
                    </select>
                    <button type="submit">Filtrer</button>
                </form>
            </div>
        </div>

        <div class="products">
        <?php
// Inclure le fichier de configuration de la base de données
require_once "../php2/config/connexion.php";
$lien = connectMaBasi();

// Filtrage par prix
$priceSort = isset($_POST['priceSort']) ? $_POST['priceSort'] : null;
$priceSortFilter = "";
if ($priceSort === "asc") {
    $priceSortFilter = "ORDER BY Prix ASC";
} elseif ($priceSort === "desc") {
    $priceSortFilter = "ORDER BY Prix DESC";
}

// Filtrage par catégorie
$category = isset($_POST['category']) ? $_POST['category'] : null;
$categoryFilter = "";
if ($category !== null) {
    $categoryFilter = "AND Categorie = $category";
}

// Filtrage par disponibilité
$availability = isset($_POST['availability']) ? $_POST['availability'] : null;
$availabilityFilter = "";
if ($availability !== null) {
    $availabilityFilter = "AND Disponible = $availability";
}

// Requête SQL avec les filtres

$sql = "SELECT * FROM produit WHERE 1=1 $categoryFilter $availabilityFilter $priceSortFilter";

$result = mysqli_query($lien, $sql) or die('Erreur SQL !' . $sql . '<br>' . mysqli_error($lien));

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<div class="product">';
        echo '<img src="' . $row['Img'] . '" >';
        echo '<p>' . $row['Designation'] . '</p>';
        echo '<p>' . $row['Prix'] . '</p>';
        echo '</div>';
    }
} else {
    echo "0 résultats";
}

// Fermer la connexion à la base de données
mysqli_close($lien);
?>


        </div>
    </div>
</body>
</html>
