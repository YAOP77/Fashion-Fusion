<?php
require_once __DIR__.'/base-bord.php';

interface LoginAdmin {
    public function login($data);
    public function logout();
}

class LoginAdministrateur extends Connexion implements LoginAdmin {
    protected $tableUser = "utilisateurs";

    public function __construct()
    {
        parent::__construct();
    }

    public function login($data) {
        $go_in = "SELECT * FROM {$this->tableUser} WHERE email = ?";
        $stmt = $this->getPDO()->prepare($go_in);
        $stmt->execute([$data['email']]);
        $verify_email = $stmt->fetch(PDO::FETCH_ASSOC);
        if($verify_email){
            if(password_verify($data['mdp'], $verify_email['mdp'])){
                $_SESSION['email'] = $verify_email['email'];
                $_SESSION['nom_utilisateur'] = $verify_email['nom_utilisateur'];
                header("location: accueil-bord.php");
                exit();
            } else {
                $msg = "Mot de passe incorrect";
            }
        } else {
            $msg = "Adresse email incorrect";
        }

        return $msg;
    }

    public function logout() {
        if(isset($_SESSION['nom_utilisateur'])){
            session_unset();
            session_destroy();
        }
    }
}

class LoginAdminFactory {
    public static function loginAdmin($connexion){
        return new LoginAdministrateur($connexion->getPDO());
    }

    public static function logoutAdmin($connexion){
        return new LoginAdministrateur($connexion->getPDO());
    }
}

interface SettingAdmin {
    public function create($data);
    public function update($data, $id);
    public function delete($id);
    public function readAll();
    public function readById($id);
    public function viewAllUsers();
}

class Administrateur extends Connexion implements SettingAdmin {
    protected $table = "produits_t";
    protected $table2 = "utilisateurs";

    public $connexion;

    public function __construct()
    {
        parent::__construct();
    }

    public function create($data) {
        $created = "INSERT INTO {$this->table} (nom_produit, image, prix, categorie, taille, couleur, origine, description_produit) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->getPDO()->prepare($created);
        return $stmt->execute
        ([
            $data['nom_produit'],
            $data['image'],
            $data['prix'],
            $data['categorie'],
            $data['taille'],
            $data['couleur'],
            $data['origine'],
            $data['description_produit']
        ]);
    }

    public function update($data, $id) {
        $updated =
        "UPDATE {$this->table}
        SET nom_produit, `image`, prix, categorie, taille, couleur, origine, description_produit
        WHERE id = ?";
        $stmt = $this->getPDO()->prepare($updated);
        return $stmt->execute
        ([
            $data['nom_produit'],
            $data['image'],
            $data['prix'],
            $data['categorie'],
            $data['taille'],
            $data['couleur'],
            $data['origine'],
            $data['description_produit'],
            $id]);
    }

    public function delete($id) {
        $deleted = "DELETE FROM {$this->table} WHERE id = ?";
        $stmt = $this->getPDO()->prepare($deleted);
        return $stmt->execute([$id]);
    }

    public function readAll() {
        $readed = "SELECT * FROM {$this->table} ORDER BY id DESC";
        $stmt = $this->getPDO()->prepare($readed);
        $stmt->execute();
        $readed_stmt = $stmt->fetchAll(PDO:: FETCH_ASSOC);
        return $readed_stmt;
    }

    public function readByID($id) {
        $readedId = "SELECT * FROM {$this->table} WHERE id = ?";
        $stmt = $this->getPDO()->prepare($readedId);
        $stmt->execute([$id]);

        if($stmt->rowCount() > 0){
            $readedId_stmt = $stmt->fetch(PDO:: FETCH_ASSOC);
            return $readedId_stmt;
        }

        $stmt->closeCursor();
    }

    public function viewAllUsers() {
        $readedUsers = "SELECT * FROM {$this->table2} ORDER BY ID DESC";
        $stmt = $this->getPDO()->prepare($readedUsers);
        $stmt->execute();
        return $stmt->fetchAll(PDO:: FETCH_ASSOC);
    }
}

class AdminFactory {
    public static function AdministrateurCreate($connexion){
        return new Administrateur($connexion->getPDO());
    }

    public static function AdministrateurUpdate($connexion){
        return new Administrateur($connexion->getPDO());
    }

    public static function AdministrateurDelete($connexion){
        return new Administrateur($connexion->getPDO());
    }

    public static function AdministrateurReadAll($connexion){
        return new Administrateur($connexion->getPDO());
    }

    public static function AdministrateurReadById($connexion){
        return new Administrateur($connexion->getPDO());
    }

    public static function AdministrateurReadedUsers($connexion){
        return new Administrateur($connexion->getPDO());
    }
}

?>