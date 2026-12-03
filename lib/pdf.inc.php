<?php
/**
 * Fonctions communes aux exports PDF d'Easy-Aero (TCPDF).
 *
 *   EaPdf               TCPDF A4 avec en-tête (club, titre du document) et pied de page (date d'édition, « Page x / y »)
 *   pdfContentWidth()   largeur utile entre les marges
 *   pdfScaleWidths()    largeurs de colonnes proportionnelles
 *   pdfParagraph()      texte sur toute la largeur
 *   pdfSectionTitle()   titre de section, jamais seul en bas de page
 *   pdfTextSection()    titre + texte, rien si le texte est vide
 *   pdfTableRow()       ligne de tableau : cellules de même hauteur, en-tête répété après un saut de page
 *   pdfInfoGrid()       grille « libellé | valeur », plusieurs paires par ligne
 *   pdfTagCell()        cellule colorée selon son libellé (Acquis, Etude, Validé, Rédaction…)
 *   pdfRight()          cellule alignée à droite
 *   pdfDate(), pdfDuration()
 *
 * pdfScaleWidths, pdfParagraph, pdfSectionTitle, pdfTableRow et pdfDate remplacent celles de pdf_approbation.php :
 * les supprimer de ce fichier et y ajouter require_once __DIR__ . '/pdf_helpers.php';
 * Les appels existants ne changent pas.
 */


if (!class_exists('TCPDF')) {                      // déjà chargé, ou autoloadé par Composer (tecnickcom/tcpdf)
    require_once CORE_ROOT.'/external/tcpdf/tcpdf.php'; // à adapter
}
// Police standard, non embarquée : couvre les accents, €, œ, ’, – et …
if (!defined('EA_PDF_FONT')) {
    define('EA_PDF_FONT', 'helvetica');
}


/* ======================================================================
 * Document
 * ====================================================================== */

/**
 * TCPDF A4 portrait, marges de 15 mm, avec en-tête et pied de page sur chaque page :
 *
 *   [logo] <Titre site>                    Dossier de formation – <Membre>
 *   ─────────────────────────────────────────────────────────────────────────────────────────
 *   …
 *   ─────────────────────────────────────────────────────────────────────────────────────────
 *   Édité le 02/12/2026 à 17:40                                                    Page 3 / 9
 */
class EaPdf extends TCPDF
{
    /** @var string texte de gauche de l'en-tête (nom du club) */
    public $headerLeft = '';
    /** @var string texte de droite de l'en-tête (titre du document) */
    public $headerRight = '';
    /** @var string|null logo PNG ou JPG, à gauche de l'en-tête */
    public $headerLogo = null;
    /** @var string texte de gauche du pied de page */
    public $footerLeft = '';

    public function __construct(string $headerLeft = '', string $headerRight = '')
    {
        parent::__construct('P', 'mm', 'A4', true, 'UTF-8', false);
        $this->headerLeft  = $headerLeft;
        $this->headerRight = $headerRight;
        $this->footerLeft  = 'Édité le ' . date('d/m/Y à H:i');

        $this->SetCreator('Easy-Aero');
        $this->SetMargins(15, 22, 15);
        $this->SetAutoPageBreak(true, 18);
        $this->SetDrawColor(190, 196, 204);
        $this->SetLineWidth(0.2);
    }

    public function Header()
    {
        $left  = $this->getMargins()['left'];
        $width = pdfContentWidth($this);

        $x = $left;
        if ($this->headerLogo) {
            $this->Image($this->headerLogo, $left, 6, 0, 7);   // 7 mm de haut, largeur proportionnelle
            $x = $this->getImageRBX() + 3;
        }
        $this->SetTextColor(75, 85, 99);
        $this->SetFont(EA_PDF_FONT, 'B', 8);
        $this->SetXY($x, 7.5);
        $this->Cell(0, 4, $this->headerLeft, 0, 0, 'L');
        $this->SetFont(EA_PDF_FONT, '', 8);
        $this->SetXY($left, 7.5);
        $this->Cell($width, 4, $this->headerRight, 0, 0, 'R');

        $this->SetDrawColor(190, 196, 204);
        $this->SetLineWidth(0.2);
        $this->Line($left, 15, $left + $width, 15);
    }

    public function Footer()
    {
        $left  = $this->getMargins()['left'];
        $width = pdfContentWidth($this);
        $y     = $this->getPageHeight() - 12;

        $this->SetDrawColor(190, 196, 204);
        $this->SetLineWidth(0.2);
        $this->Line($left, $y, $left + $width, $y);

        $this->SetFont(EA_PDF_FONT, '', 7.5);
        $this->SetTextColor(110, 117, 125);
        $this->SetXY($left, $y + 1.5);
        $this->Cell($width / 2, 4, $this->footerLeft, 0, 0, 'L');
        // getAliasRightShift() : sans lui, TCPDF aligne mal à droite les numéros de page, remplacés à la fin
        $this->Cell($width / 2, 4, $this->getAliasRightShift() . 'Page ' . $this->getAliasNumPage()
            . ' / ' . $this->getAliasNbPages(), 0, 0, 'R');
    }
}


/* ======================================================================
 * Mise en page
 * ====================================================================== */

/** Largeur utile entre les marges gauche et droite. */
function pdfContentWidth(TCPDF $pdf): float
{
    $margins = $pdf->getMargins();
    return $pdf->getPageWidth() - $margins['left'] - $margins['right'];
}

/** Largeurs de colonnes proportionnelles, ramenées à la largeur disponible. */
function pdfScaleWidths(array $ratios, float $total): array
{
    $sum = array_sum($ratios);
    return array_map(function ($r) use ($sum, $total) { return $r * $total / $sum; }, $ratios);
}

/** Texte sur toute la largeur, aligné sur le bord des tableaux. */
function pdfParagraph(TCPDF $pdf, string $text, string $style = '', float $size = 9, array $color = [31, 41, 51]): void
{
    $pdf->setCellPaddings(0, 0, 0, 0);
    $pdf->SetFont(EA_PDF_FONT, $style, $size);
    $pdf->SetTextColor(...$color);
    $pdf->MultiCell(0, 0, $text, 0, 'L', false, 1);   // hauteur 0 : calculée d'après le texte
}

/**
 * Titre de section, jamais seul en bas de page : s'il reste moins de $keepWith mm sous le titre,
 * il passe à la page suivante. Augmenter $keepWith pour garder un petit bloc entier avec son titre.
 */
function pdfSectionTitle(TCPDF $pdf, string $title, float $keepWith = 25): void
{
    if ($pdf->GetY() + $keepWith > $pdf->getPageHeight() - $pdf->getBreakMargin()) {
        $pdf->AddPage();
    }
    pdfParagraph($pdf, $title, 'B', 10);
    $pdf->Ln(1.5);
}

/** Titre de section suivi d'un texte. Rien du tout si le texte est vide. */
function pdfTextSection(TCPDF $pdf, string $title, ?string $text): void
{
    if (trim((string) $text) === '') {
        return;
    }
    pdfSectionTitle($pdf, $title);
    pdfParagraph($pdf, trim($text));
    $pdf->Ln(4);
}


/* ======================================================================
 * Tableaux
 * ====================================================================== */

/**
 * Une ligne de tableau dont toutes les cellules prennent la hauteur de la plus haute.
 *
 * $style : style de toute la ligne
 *     normal | header (gras, fond gris) | current (fond vert pâle) | review (italique gris) | highlight (fond rouge pâle)
 *
 * $cells : un texte par cellule, ou un tableau pour une cellule particulière. Seules les clés données
 *     remplacent le style de la ligne :
 *     ['text' => 'Validé', 'color' => [r, g, b], 'font' => 'B', 'fill' => [r, g, b], 'align' => 'R', 'link' => $link]
 *     'font' : '' | 'B' | 'I' | 'BI'     'align' : L | C | R     'link' : valeur renvoyée par $pdf->AddLink()
 *
 * $onNewPage : appelée après un saut de page, pour répéter l'en-tête du tableau.
 */
function pdfTableRow(TCPDF $pdf, array $widths, array $cells, string $style = 'normal', ?callable $onNewPage = null): void
{
    $rowStyles = [
        'normal'    => ['font' => '',  'color' => [31, 41, 51],    'fill' => null],
        'header'    => ['font' => 'B', 'color' => [31, 41, 51],    'fill' => [238, 241, 244]],
        'current'   => ['font' => '',  'color' => [31, 41, 51],    'fill' => [234, 246, 238]],
        'review'    => ['font' => 'I', 'color' => [110, 117, 125], 'fill' => null],
        'highlight' => ['font' => '',  'color' => [31, 41, 51],    'fill' => [253, 226, 218]],
    ];
    if (!isset($rowStyles[$style])) {
        throw new InvalidArgumentException("Style de ligne inconnu : $style");
    }

    $widths = array_values($widths);
    $cells  = array_values($cells);
    foreach ($cells as $i => $cell) {
        $cell = (is_array($cell) ? $cell : ['text' => $cell]) + $rowStyles[$style] + ['align' => 'L', 'link' => null];
        $cell['text'] = (string) ($cell['text'] ?? '');
        $cells[$i] = $cell;
    }

    $pdf->setCellPaddings(1.5, 1.2, 1.5, 1.2);
    $rowHeight = 0;
    foreach ($cells as $i => $cell) {
        $pdf->SetFont(EA_PDF_FONT, $cell['font'], 8.5);
        $rowHeight = max($rowHeight, $pdf->getStringHeight($widths[$i], $cell['text'], false, true, '', 1));
    }

    // Saut de page géré ici : sinon TCPDF couperait la ligne au milieu, cellule par cellule
    if ($pdf->GetY() + $rowHeight > $pdf->getPageHeight() - $pdf->getBreakMargin()) {
        $pdf->AddPage();
        if ($onNewPage) {
            $onNewPage();
        }
        $pdf->setCellPaddings(1.5, 1.2, 1.5, 1.2);
    }

    // Couleurs redéfinies à chaque ligne : l'en-tête de page (logo, ligne) les modifie
    $pdf->SetDrawColor(190, 196, 204);
    $pdf->SetLineWidth(0.2);

    $x0 = $pdf->getMargins()['left'];
    $y0 = $pdf->GetY();
    $x  = $x0;
    foreach ($cells as $i => $cell) {
        $pdf->SetFont(EA_PDF_FONT, $cell['font'], 8.5);
        $pdf->SetTextColor(...$cell['color']);
        if ($cell['fill'] !== null) {
            $pdf->SetFillColor(...$cell['fill']);
        }
        // $rowHeight est une hauteur minimale : toutes les cellules de la ligne ont la même bordure
        $pdf->MultiCell($widths[$i], $rowHeight, $cell['text'], 1, $cell['align'], $cell['fill'] !== null,
                        0, $x, $y0, true, 0, false, true, 0, 'T', false);
        if ($cell['link'] !== null) {
            $pdf->Link($x, $y0, $widths[$i], $rowHeight, $cell['link']);
        }
        $x += $widths[$i];
    }
    $pdf->SetXY($x0, $y0 + $rowHeight);
}

/**
 * Grille de paires « libellé | valeur », $perRow paires par ligne :
 *
 *   | Instructeur           | Romain NIES | Statut              | Pause |
 *   | Début de la formation | 06/03/2023  | Fin de la formation | –     |
 *
 * $pairs : ['Libellé' => valeur, …] dans l'ordre d'affichage. Une valeur peut être une cellule enrichie
 * (voir pdfTableRow), une valeur vide s'affiche « – ».
 */
function pdfInfoGrid(TCPDF $pdf, array $pairs, int $perRow = 2): void
{
    $ratios = [];
    for ($i = 0; $i < $perRow; $i++) {
        array_push($ratios, 18, 32);   // libellé, valeur
    }
    $widths = pdfScaleWidths($ratios, pdfContentWidth($pdf));

    foreach (array_chunk($pairs, $perRow, true) as $chunk) {
        $cells = [];
        foreach ($chunk as $label => $value) {
            $text = is_array($value) ? ($value['text'] ?? '') : $value;
            $cells[] = ['text' => $label, 'color' => [90, 98, 110], 'fill' => [247, 248, 250]];
            $cells[] = trim((string) $text) === '' ? '–' : $value;
        }
        while (count($cells) < 2 * $perRow) {   // dernière ligne incomplète
            $cells[] = '';
        }
        pdfTableRow($pdf, $widths, $cells);
    }
}

/**
 * Cellule en gras et en couleur selon son libellé : vert pour Acquis ou Validé, ambre pour Etude
 * ou Rédaction, rouge pour Insuffisant… Un libellé absent de la liste reste en texte normal.
 * Compléter la liste avec les libellés d'Easy-Aero (en minuscules, sans accents).
 */
function pdfTagCell(?string $text): array
{
    $green = [30, 130, 76];
    $amber = [180, 108, 0];
    $red   = [192, 57, 43];
    $grey  = [110, 117, 125];
    $colors = [
        'acquis'      => $green,
        'suffisant'   => $green,
        'valide'      => $green,
        'en cours'    => $green,
        'etude'       => $amber,
        'redaction'   => $amber,
        'pause'       => $amber,
        'insuffisant' => $red,
        'non valide'  => $red,
        'non inscrit' => $red,
        'non vu'      => $grey,
    ];
    $key = strtr(mb_strtolower(trim((string) $text)), ['é' => 'e', 'è' => 'e', 'ê' => 'e', 'à' => 'a']);
    if (!isset($colors[$key])) {
        return ['text' => (string) $text];
    }
    return ['text' => $text, 'color' => $colors[$key], 'font' => 'B'];
}

/** Cellule alignée à droite, pour les nombres et les durées. */
function pdfRight($text): array
{
    return ['text' => (string) $text, 'align' => 'R'];
}


/* ======================================================================
 * Formats
 * ====================================================================== */

/**
 * 2026-09-01 → 01/09/2026 ; avec $withTime : 2026-09-01 14:32:05 → 01/09/2026 à 14:32.
 * Une date sans heure reste sans heure, même avec $withTime.
 */
function pdfDate(?string $date, bool $withTime = false): string
{
    if ($date === null || $date === '' || substr($date, 0, 4) === '0000') {
        return '';
    }
    $timestamp = strtotime($date);
    $withTime  = $withTime && strlen(trim($date)) > 10;
    return $timestamp === false ? $date : date($withTime ? 'd/m/Y à H:i' : 'd/m/Y', $timestamp);
}

/** Minutes → 23h22, 0h50 ; null → ''. */
function pdfDuration($minutes): string
{
    if ($minutes === null || $minutes === '') {
        return '';
    }
    $minutes = (int) $minutes;
    return sprintf('%dh%02d', intdiv($minutes, 60), $minutes % 60);
}
