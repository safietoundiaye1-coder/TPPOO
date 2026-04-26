<?php

// ==================== Partie 1 : Classe de base ====================
class Personne {
    private int $id;
    private string $nom;
    private string $email;

    public function __construct(int $id, string $nom, string $email) {
        $this->id = $id;
        $this->nom = $nom;
        $this->email = $email;
    }

    // Getters
    public function getId(): int {
        return $this->id;
    }

    public function getNom(): string {
        return $this->nom;
    }

    public function getEmail(): string {
        return $this->email;
    }

    // Setters
    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setNom(string $nom): void {
        $this->nom = $nom;
    }

    public function setEmail(string $email): void {
        $this->email = $email;
    }

    public function afficherInfos(): void {
        echo "ID: {$this->id}, Nom: {$this->nom}, Email: {$this->email}";
    }
}

// ==================== Partie 6 : Interface Authentifiable ====================
interface Authentifiable {
    public function seConnecter(): void;
}

// ==================== Partie 7 : Interface Affichable ====================
interface Affichable {
    public function afficher(): void;
}

// ==================== Partie 2, 5, 6, 9 ====================
abstract class Utilisateur extends Personne implements Authentifiable, Affichable {
    private string $login;
    private string $motDePasse;

    // Attribut statique (Partie 9)
    public static int $nombreUtilisateurs = 0;

    public function __construct(int $id, string $nom, string $email, string $login, string $motDePasse) {
        parent::__construct($id, $nom, $email);
        $this->login = $login;
        $this->motDePasse = $motDePasse;
        self::$nombreUtilisateurs++; // Incrémentation dans le constructeur
    }

    // Getters & Setters
    public function getLogin(): string {
        return $this->login;
    }

    public function setLogin(string $login): void {
        $this->login = $login;
    }

    public function getMotDePasse(): string {
        return $this->motDePasse;
    }

    public function setMotDePasse(string $motDePasse): void {
        $this->motDePasse = $motDePasse;
    }

    // Implémentation de Authentifiable
    public function seConnecter(): void {
        echo "{$this->getLogin()} est connecté.<br>";
    }

    // Méthode abstraite (Partie 5)
    abstract public function afficherRole(): void;

    // Méthode statique (Partie 9)
    public static function afficherNombre(): void {
        echo "Nombre total d'utilisateurs : " . self::$nombreUtilisateurs . "<br>";
    }
}

// ==================== Partie 3 : Client (avec Partie 4 et Partie 10) ====================
class Client extends Utilisateur {
    private string $typeClient; // "simple" ou "premium"

    // Constantes (Partie 10)
    const TAUX_SIMPLE = 0.05;
    const TAUX_PREMIUM = 0.15;

    public function __construct(int $id, string $nom, string $email, string $login, string $motDePasse, string $typeClient) {
        parent::__construct($id, $nom, $email, $login, $motDePasse);
        $this->typeClient = $typeClient;
    }

    public function getTypeClient(): string {
        return $this->typeClient;
    }

    public function setTypeClient(string $typeClient): void {
        $this->typeClient = $typeClient;
    }

    // Méthode spécifique
    public function calculerReduction(float $montant): float {
        if ($this->typeClient === "premium") {
            return $montant * self::TAUX_PREMIUM;
        } else {
            return $montant * self::TAUX_SIMPLE;
        }
    }

    // Redéfinition de afficherInfos() (Partie 4)
    public function afficherInfos(): void {
        parent::afficherInfos();
        echo ", Type client: {$this->typeClient}<br>";
    }

    // Implémentation de la méthode abstraite
    public function afficherRole(): void {
        echo "Rôle : Client (type {$this->typeClient})<br>";
    }

    // Implémentation de Affichable
    public function afficher(): void {
        $this->afficherInfos();
        $this->afficherRole();
    }
}

// ==================== Partie 3 : Employe ====================
class Employe extends Utilisateur {
    private float $salaire;

    public function __construct(int $id, string $nom, string $email, string $login, string $motDePasse, float $salaire) {
        parent::__construct($id, $nom, $email, $login, $motDePasse);
        $this->salaire = $salaire;
    }

    public function getSalaire(): float {
        return $this->salaire;
    }

    public function setSalaire(float $salaire): void {
        $this->salaire = $salaire;
    }

    public function calculerSalaireAnnuel(): float {
        return $this->salaire * 12;
    }

    public function afficherRole(): void {
        echo "Rôle : Employé<br>";
    }

    public function afficherInfos(): void {
        parent::afficherInfos();
        echo ", Salaire mensuel: {$this->salaire} €<br>";
    }

    public function afficher(): void {
        $this->afficherInfos();
        $this->afficherRole();
        echo "Salaire annuel : " . $this->calculerSalaireAnnuel() . " €<br>";
    }
}

// ==================== Partie 3 : Administrateur ====================
class Administrateur extends Utilisateur {
    public function __construct(int $id, string $nom, string $email, string $login, string $motDePasse) {
        parent::__construct($id, $nom, $email, $login, $motDePasse);
    }

    public function supprimerUtilisateur(Utilisateur $utilisateur): void {
        echo "L'administrateur {$this->getLogin()} a supprimé l'utilisateur {$utilisateur->getLogin()}.<br>";
    }

    public function afficherRole(): void {
        echo "Rôle : Administrateur<br>";
    }

    public function afficherInfos(): void {
        parent::afficherInfos();
        echo "<br>";
    }

    public function afficher(): void {
        $this->afficherInfos();
        $this->afficherRole();
    }
}

// ==================== Partie 8 : Polymorphisme ====================
function afficherUtilisateur(Affichable $u): void {
    $u->afficher();
    echo "<br>";
}

// ==================== TESTS (Programme principal) ====================
echo "<h2>=== TP POO PHP - Gestion des Utilisateurs ===</h2>";

// Création des utilisateurs
$client = new Client(1, "Alice Martin", "alice@mail.com", "alice123", "pass123", "premium");
$employe = new Employe(2, "Bob Dupont", "bob@mail.com", "bob_dup", "pass456", 2500.00);
$admin = new Administrateur(3, "Charlie Admin", "charlie@admin.com", "admin", "adminpass");

// Affichage du nombre d'utilisateurs (statique)
Utilisateur::afficherNombre();
echo "<br>";

// Test des méthodes
echo "<h3>--- Test Client ---</h3>";
$client->seConnecter();
$client->afficherInfos();
$client->afficherRole();
echo "Réduction sur 100€ : " . $client->calculerReduction(100) . " €<br><br>";

echo "<h3>--- Test Employé ---</h3>";
$employe->seConnecter();
$employe->afficherInfos();
$employe->afficherRole();
echo "Salaire annuel : " . $employe->calculerSalaireAnnuel() . " €<br><br>";

echo "<h3>--- Test Administrateur ---</h3>";
$admin->seConnecter();
$admin->afficherInfos();
$admin->afficherRole();
$admin->supprimerUtilisateur($client);
echo "<br>";

// Test du polymorphisme
echo "<h3>--- Test Polymorphisme (afficherUtilisateur) ---</h3>";
afficherUtilisateur($client);
afficherUtilisateur($employe);
afficherUtilisateur($admin);

// Vérification de la constante
echo "<h3>--- Vérification constantes ---</h3>";
echo "Taux réduction simple : " . Client::TAUX_SIMPLE * 100 . "%<br>";
echo "Taux réduction premium : " . Client::TAUX_PREMIUM * 100 . "%<br>";

?>