
<?php


class CompteBancaire
{
    public const DEVISE = 'MAD';
    public const PLAFOND_RETRAIT = 5000.0;

    private static int $nombreComptes = 0;

    private string $numero;
    private string $titulaire;
    private float $solde;

    // Constructeur
    public function __construct(
        string $numero,
        string $titulaire,
        float $soldeInitial = 0.0
    ) {
        // Valider le numero
        if (!self::estNumeroValide($numero)) {
            throw new InvalidArgumentException("Numero invalide");
        }

        // Valider le solde initial
        if ($soldeInitial < 0) {
            throw new InvalidArgumentException("Solde initial negatif");
        }

        $this->numero = $numero;
        $this->setTitulaire($titulaire);
        $this->solde = $soldeInitial;

        // Incrementer le nombre de comptes
        self::$nombreComptes++;
    }

    // Getters
    public function getNumero(): string
    {
        return $this->numero;
    }

    public function getTitulaire(): string
    {
        return $this->titulaire;
    }

    public function getSolde(): float
    {
        return $this->solde;
    }

    // Setter
    public function setTitulaire(string $titulaire): void
    {
        $titulaire = trim($titulaire);

        if ($titulaire === '') {
            throw new InvalidArgumentException("Titulaire vide");
        }

        $this->titulaire = $titulaire;
    }

    // Deposer
    public function deposer(float $montant): void
    {
        if ($montant <= 0) {
            throw new InvalidArgumentException("Montant invalide");
        }

        $this->solde += $montant;
    }

    // Retirer
    public function retirer(float $montant): void
    {
        if ($montant <= 0) {
            throw new InvalidArgumentException("Montant invalide");
        }

        if ($montant > self::PLAFOND_RETRAIT) {
            throw new RuntimeException("Plafond de retrait depasse");
        }

        if ($montant > $this->solde) {
            throw new RuntimeException("Solde insuffisant");
        }

        $this->solde -= $montant;
    }

    // Virement
    public function virerVers(
        CompteBancaire $destinataire,
        float $montant
    ): void {
        if ($destinataire === $this) {
            throw new InvalidArgumentException(
                "Virement vers soi-meme impossible"
            );
        }

        $this->retirer($montant);
        $destinataire->deposer($montant);
    }

    // Affichage du compte
    public function __toString(): string
    {
        return $this->numero . " - " .
               $this->titulaire . " : " .
               number_format($this->solde, 2, '.', '') .
               " " . self::DEVISE;
    }

    // Nombre de comptes
    public static function getNombreComptes(): int
    {
        return self::$nombreComptes;
    }

    // Validation du numero
    public static function estNumeroValide(string $numero): bool
    {
        return preg_match("/^CB\d{6}$/", $numero) === 1;
    }
}
?>

<?php


abstract class CompteBancaire2
{
    public const DEVISE = 'MAD';
    public const PLAFOND_RETRAIT = 5000.0;

    private static int $nombreComptes = 0;

    private string $numero;
    private string $titulaire;
    protected float $solde;

    public function __construct(
        string $numero,
        string $titulaire,
        float $soldeInitial = 0.0
    ) {
        if (!self::estNumeroValide($numero)) {
            throw new InvalidArgumentException("Numero invalide");
        }

        if ($soldeInitial < 0) {
            throw new InvalidArgumentException("Solde initial negatif");
        }

        $this->numero = $numero;
        $this->setTitulaire($titulaire);
        $this->solde = $soldeInitial;

        self::$nombreComptes++;
    }

    // Getters
    public function getNumero(): string
    {
        return $this->numero;
    }

    public function getTitulaire(): string
    {
        return $this->titulaire;
    }

    public function getSolde(): float
    {
        return $this->solde;
    }

    // Setter
    public function setTitulaire(string $titulaire): void
    {
        $titulaire = trim($titulaire);

        if ($titulaire === '') {
            throw new InvalidArgumentException("Titulaire vide");
        }

        $this->titulaire = $titulaire;
    }

    // Deposer
    public function deposer(float $montant): void
    {
        if ($montant <= 0) {
            throw new InvalidArgumentException("Montant invalide");
        }

        $this->solde += $montant;
    }

    // Methode abstraite
    abstract public function getType(): string;

    // Solde disponible par defaut
    protected function soldeDisponible(): float
    {
        return $this->solde;
    }

    // Retirer
    public function retirer(float $montant): void
    {
        if ($montant <= 0) {
            throw new InvalidArgumentException("Montant invalide");
        }

        if ($montant > self::PLAFOND_RETRAIT) {
            throw new RuntimeException("Plafond de retrait depasse");
        }

        if ($montant > $this->soldeDisponible()) {
            throw new RuntimeException("Solde insuffisant");
        }

        $this->solde -= $montant;
    }

    // Virement
    public function virerVers(
        CompteBancaire $destinataire,
        float $montant
    ): void {
        if ($destinataire === $this) {
            throw new InvalidArgumentException(
                "Virement vers soi-meme impossible"
            );
        }

        $this->retirer($montant);
        $destinataire->deposer($montant);
    }

    // Affichage
    public function __toString(): string
    {
        return "[" . $this->getType() . "] " .
               $this->numero . " - " .
               $this->titulaire . " : " .
               number_format($this->solde, 2, '.', '') .
               " " . self::DEVISE;
    }

    // Nombre de comptes
    public static function getNombreComptes(): int
    {
        return self::$nombreComptes;
    }

    // Validation numero
    public static function estNumeroValide(string $numero): bool
    {
        return preg_match("/^CB\d{6}$/", $numero) === 1;
    }
}
?>

<?php
require_once "CompteBancaire.php";

class CompteEpargne extends CompteBancaire
{
    private float $taux;

    public const SOLDE_MINIMUM = 100.0;

    public function __construct(
        string $numero,
        string $titulaire,
        float $soldeInitial,
        float $taux
    ) {
        parent::__construct($numero, $titulaire, $soldeInitial);

        if ($taux < 0 || $taux > 100) {
            throw new InvalidArgumentException("Taux invalide");
        }

        $this->taux = $taux;
    }

    protected function soldeDisponible(): float
    {
        return max(0, $this->solde - self::SOLDE_MINIMUM);
    }

    public function getType(): string
    {
        return "Épargne";
    }

    public function calculerInterets(): float
    {
        return $this->solde * $this->taux / 100;
    }

    public function ajouterInterets(): void
    {
        $this->deposer($this->calculerInterets());
    }

    public function __toString(): string
    {
        return parent::__toString() .
               " (taux " . $this->taux . " %)";
    }
}
?>

