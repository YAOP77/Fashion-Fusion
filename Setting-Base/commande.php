<?php
// require_once __DIR__.'/base.php';

// GESTION D'AUTENTIFICATION
interface SettingUser {
    public function create($data);
    public function login($data);
    public function logout();
}

class Users extends Connexion implements SettingUser {
    protected $Userstable = 'utilisateurs';

    public function __construct()
    {
        parent::__construct();
    }

    public function create($data) {
        $verify_create = "SELECT * FROM {$this->Userstable} WHERE email = ?";
        $stmt = $this->getPDO()->prepare($verify_create);
        $stmt->execute([$data['email']]);

        // $verify_email = $stmt->fetchAll(PDO:: FETCH_OBJ);

        if($stmt->rowCount() > 1){
            $msg1 = "L'email est déjà utilisé";
            return $msg1;
        } else {
            $created = "INSERT INTO {$this->Userstable} (nom_utilisateur, email, numero, mdp) VALUES (?, ?, ?, ?)";
            $stmt = $this->getPDO()->prepare($created);
            $stmt->execute([
                $data['nom_utilisateur'],
                $data['email'],
                $data['numero'],
                password_hash(
                $data['mdp'], PASSWORD_BCRYPT
                )
            ]);
            
            header("location: accueil.php");
            // $msg1 = "L'utilisateur a été créé avec succès";
            // return $msg1;
        }
    }

    public function login($data) {
        $go_in = "SELECT * FROM {$this->Userstable} WHERE email = ?";
        $stmt = $this->getPDO()->prepare($go_in);
        $stmt->execute([$data['email']]);

        $verify_email = $stmt->fetch(PDO:: FETCH_ASSOC);

        if($verify_email){
            if(password_verify($data['mdp'], $verify_email['mdp'])){
                $_SESSION['email'] = $verify_email['email'];
                $_SESSION['nom_utilisateur'] = $verify_email['nom_utilisateur'];
                header("location: accueil.php");
            } else {
                $msg2 = "Mot de passe incorrect";
            }
        } else {
            $msg2 = "L'email n'est pas trouvé";
        }
        return $msg2;
    }

    public function logout() {
        if(isset($_SESSION['nom_utilisateur'])){
            session_unset();
            session_destroy();
            header("location: login.php");
        }
    }
}

class UsersFactory {
    public static function createUsers($connexion){
        return new Users($connexion->getPDO());
    }

    public static function loginUsers($connexion){
        return new Users($connexion->getPDO());
    }

    public static function logoutUser($connexion){
        return new Users($connexion->getPDO());
    }
}

//GESTTION DES UTILISATEURS

interface UsersReade {
    public function readeAll();
    public function readeById($id);
    public function readeTShirt();
    public function readeByPants();
    public function readeByWatch();
    public function readeByShoes();
    public function readeByBags();
    public function search($data);
}

class UsersReaded extends Connexion implements UsersReade {
    protected $table = "produits_t";

    public function __construct()
    {
        parent::__construct();
    }

    public function readeAll(){
        $readed =
        " (SELECT * FROM {$this->table} WHERE categorie = 't-shirt' ORDER BY id DESC LIMIT 2)
            UNION
        (SELECT * FROM {$this->table} WHERE categorie = 'pantalon' ORDER BY id DESC LIMIT 2)
            UNION
        (SELECT * FROM {$this->table} WHERE categorie = 'chaussures' ORDER BY id DESC LIMIT 2)
            UNION
        (SELECT * FROM {$this->table} WHERE categorie = 'sacs' ORDER BY id DESC LIMIT 2)
            UNION
        (SELECT * FROM {$this->table} WHERE categorie = 'montres' ORDER BY id DESC LIMIT 2)
            ORDER BY id DESC;
        ";
    
        $stmt = $this->getPDO()->query($readed);

        return $stmt->fetchAll(PDO:: FETCH_OBJ);
    }

    public function readeById($id){
        $readedById = "SELECT * FROM {$this->table} WHERE id = ?";
        $stmt = $this->getPDO()->prepare($readedById);
        $stmt->execute([$id]);

        if($stmt->rowCount() > 0){
            $view = $stmt->fetch(PDO:: FETCH_ASSOC);
            $stmt->closeCursor();
            return $view;
        }
    }

    public function readeTShirt() {
        $readedShirt = "SELECT * FROM {$this->table} WHERE categorie = 't-shirt' ORDER BY id DESC";
        $stmt = $this->getPDO()->prepare($readedShirt);
        $stmt->execute();
        return $stmt->fetchAll(PDO:: FETCH_ASSOC);
    }
    
    public function readeByPants() {
        $readedPants = "SELECT * FROM {$this->table} WHERE categorie = 'pantalon' ORDER BY id DESC";
        $stmt = $this->getPDO()->prepare($readedPants);
        $stmt->execute();
        return $stmt->fetchAll(PDO:: FETCH_ASSOC);
    }
    
    public function readeByWatch() {
        $readedWatch = "SELECT * FROM {$this->table} WHERE categorie = 'montres' ORDER BY id DESC";
        $stmt = $this->getPDO()->prepare($readedWatch);
        $stmt->execute();
        return $stmt->fetchAll(PDO:: FETCH_ASSOC);
    }
    
    public function readeByShoes() {
        $readedShoes = "SELECT * FROM {$this->table} WHERE categorie = 'chaussures' ORDER BY id DESC";
        $stmt = $this->getPDO()->prepare($readedShoes);
        $stmt->execute();
        return $stmt->fetchAll(PDO:: FETCH_ASSOC);
    }
    
    public function readeByBags() {
        $readedBags = "SELECT * FROM {$this->table} WHERE categorie = 'sacs' ORDER BY id DESC";
        $stmt = $this->getPDO()->prepare($readedBags);
        $stmt->execute();
        return $stmt->fetchAll(PDO:: FETCH_ASSOC);
    }

    
    public function search($data) {
        $searcher = "SELECT * FROM {$this->table} WHERE nom_produit LIKE ? OR description_produit LIKE ? OR categorie LIKE ?";
        $stmt = $this->getPDO()->prepare($searcher);
        $searchterm = "%". $data ."%";
        $stmt->execute([$searchterm, $searchterm, $searchterm]);

        if($stmt->rowCount() > 0){
            $stmt_seach = $stmt->fetchAll(PDO:: FETCH_ASSOC);
            $stmt->closeCursor();
            return $stmt_seach;
        }
    }
}

class UsersReadedFactory {
    public static function usersAll($connexion){
        return new UsersReaded($connexion->getPDO());
    }

    public static function usersByID($connexion){
        return new UsersReaded($connexion->getPDO());
    }

    public static function usersShirt($connexion){
        return new UsersReaded($connexion->getPDO());
    }

    public static function usersPants($connexion){
        return new UsersReaded($connexion->getPDO());
    }

    public static function usersWatch($connexion){
        return new UsersReaded($connexion->getPDO());
    }

    public static function usersShoes($connexion){
        return new UsersReaded($connexion->getPDO());
    }

    public static function usersBags($connexion){
        return new UsersReaded($connexion->getPDO());
    }

    public static function UserSearch($connexion){
        return new UsersReaded($connexion->getPDO());
    }
}

// GESTION DE PANIER D'ACHAT

interface SettingPanier {
    public function readePanier();
    public function addPanier($id, $nom, $prix, $quantite);
    public function incrementationPanier($id);
    public function decrementationPanier($id);
    public function deletePanier($id);
}

class GestionPanier extends Connexion implements SettingPanier {
    protected $table = 'panier';

    public function __construct() {
        parent::__construct();

        if (!isset($_SESSION['panier'])) {
            $_SESSION['panier'] = [];
        }
    }

    public function readePanier() {
        return $_SESSION['panier'];
    }

    public function addPanier($id, $nom, $prix, $quantite = 1) {
        if (isset($_SESSION['panier'][$id])) {
            $_SESSION['panier'][$id]['quantite'] += $quantite;
        } else {
            $_SESSION['panier'][$id] =
            [
                'id' => $id,
                'nom' => $nom,
                'prix' => $prix,
                'quantite' => $quantite
            ];
        }
    }

    public function incrementationPanier($id) {
        if (isset($_SESSION['panier'][$id])) {
            $_SESSION['panier'][$id]['quantite']++;
        }
    }

    public function decrementationPanier($id) {
        if (isset($_SESSION['panier'][$id]) && $_SESSION['panier'][$id]['quantite'] > 1) {
            $_SESSION['panier'][$id]['quantite']--;
        }
    }

    public function deletePanier($id) {
        if (isset($_SESSION['panier'][$id])) {
            unset($_SESSION['panier'][$id]);
        }
    }
}

class MyGestionPanierFactory {
    public static function readedOfPanier($connexion){
        return new GestionPanier($connexion->getPDO());
    }

    public static function addOfPanier($connexion){
        return new GestionPanier($connexion->getPDO());
    }

    public static function incrementeOfPanier($connexion){
        return new GestionPanier($connexion->getPDO());
    }

    public static function decrementeOfPanier($connexion){
        return new GestionPanier($connexion->getPDO());
    }

    public static function deleteOfPanier($connexion){
        return new GestionPanier($connexion->getPDO());
    }
}
?>