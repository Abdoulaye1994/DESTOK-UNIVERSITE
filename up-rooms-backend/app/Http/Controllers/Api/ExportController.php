<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Salle;
use App\Models\Planning;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    /**
     * EXPORT PDF - Liste des salles
     */
    public function sallesPdf()
    {
        $salles = Salle::orderBy('nom')->get();
        
        $html = '
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: "DejaVu Sans", Helvetica, Arial, sans-serif; font-size: 12px; color: #333; }
                .header { text-align: center; border-bottom: 2px solid #0B6E4F; padding-bottom: 10px; margin-bottom: 20px; }
                .header h1 { color: #0B6E4F; margin: 0; font-size: 20px; }
                .header p { margin: 5px 0 0; color: #666; font-size: 11px; }
                table { width: 100%; border-collapse: collapse; }
                th { background-color: #0B6E4F; color: white; padding: 10px; text-align: left; font-size: 11px; }
                td { padding: 8px; border-bottom: 1px solid #ddd; font-size: 11px; }
                tr:nth-child(even) { background-color: #f9f9f9; }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>UP-ROOMS - Liste des salles</h1>
                <p>Universite de Parakou - Genere le ' . date('d/m/Y H:i') . '</p>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Nom</th>
                        <th>Code</th>
                        <th>Type</th>
                        <th>Capacite</th>
                        <th>Batiment</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>';
        
        foreach ($salles as $index => $salle) {
            $html .= '<tr>
                <td>' . ($index + 1) . '</td>
                <td><strong>' . htmlspecialchars($salle->nom) . '</strong></td>
                <td>' . htmlspecialchars($salle->code) . '</td>
                <td>' . htmlspecialchars($salle->type) . '</td>
                <td>' . $salle->capacite . ' places</td>
                <td>' . htmlspecialchars($salle->batiment) . '</td>
                <td>' . ucfirst($salle->statut) . '</td>
            </tr>';
        }
        
        $html .= '</tbody></table></body></html>';

        $pdf = Pdf::loadHTML($html);
        return $pdf->download('liste_salles_up_rooms.pdf');
    }

    /**
     * EXPORT PDF - Planning Maitre
     */
    public function planningPdf()
    {
        $plannings = Planning::with(['cours.entite', 'salle', 'groupe'])
            ->orderBy('jour')
            ->orderBy('heure_debut')
            ->get();

        $groupes = $plannings->groupBy(function($p) {
            $entite = $p->cours->entite->code ?? 'AUTRE';
            $filiere = $p->groupe->filiere ?? '';

            if (strtoupper($entite) === 'FLASH') {
                if (stripos($filiere, 'Socio') !== false || stripos($filiere, 'Anglais') !== false) return 'FLASH / Sociologie & Anglais';
                if (stripos($filiere, 'Allemand') !== false || stripos($filiere, 'Espagnol') !== false) return 'FLASH / Allemand & Espagnol';
                if (stripos($filiere, 'Géo') !== false || stripos($filiere, 'Lettres') !== false) return 'FLASH / Geographie & Lettres';
                if (stripos($filiere, 'Arabe') !== false) return 'FLASH / Arabe';
                return 'FLASH / Autres filieres';
            }
            return $entite;
        })->sortKeys();

        $couleurs = [
            'FLASH' => '#0B6E4F', 'FDSP' => '#2563EB', 'FASEG' => '#F4A300',
            'FA' => '#16A34A', 'FM' => '#DC2626', 'IUT' => '#7C3AED',
            'IFSIO' => '#0891B2', 'ENSTP' => '#EA580C', 'ENSPD' => '#BE185D',
            'ENATSE' => '#65A30D', 'EDS' => '#64748B',
        ];

        $html = '
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
                @page { margin: 15mm 15mm 20mm 15mm; }
                body { font-family: "DejaVu Sans", Helvetica, Arial, sans-serif; font-size: 10px; color: #1E293B; }
                
                .header { display: table; width: 100%; border-bottom: 3px solid #0B6E4F; padding-bottom: 15px; margin-bottom: 25px; }
                .header-left { display: table-cell; vertical-align: middle; width: 70%; }
                .header-right { display: table-cell; vertical-align: middle; text-align: right; width: 30%; }
                .header h1 { color: #0B6E4F; font-size: 22px; margin: 0 0 5px 0; letter-spacing: -0.5px; }
                .header p { margin: 2px 0; color: #475569; font-size: 10px; }
                .header .subtitle { font-size: 13px; font-weight: bold; color: #1E293B; margin-top: 5px; }
                .header .logo { width: 70px; height: 70px; background: #0B6E4F; border-radius: 12px; color: white; text-align: center; line-height: 70px; font-weight: bold; font-size: 20px; display: inline-block; }
                
                .info-bar { background: #F1F5F9; border-radius: 8px; padding: 12px 16px; margin-bottom: 25px; display: table; width: 100%; }
                .info-item { display: table-cell; vertical-align: middle; padding-right: 15px; }
                .info-item:last-child { padding-right: 0; text-align: right; }
                .info-label { font-size: 9px; color: #64748B; text-transform: uppercase; letter-spacing: 0.5px; font-weight: bold; }
                .info-value { font-size: 13px; font-weight: bold; color: #0F172A; }
                
                .entite-card { border: 1px solid #E2E8F0; border-radius: 10px; margin-bottom: 20px; overflow: hidden; }
                .entite-header { padding: 10px 16px; color: white; font-weight: bold; font-size: 12px; letter-spacing: 0.5px; }
                .entite-header .code { opacity: 0.8; font-size: 10px; margin-left: 8px; }
                
                .plage-header { padding: 6px 16px; background: #F8FAFC; color: #475569; font-size: 10px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; border-top: 1px solid #E2E8F0; border-bottom: 1px solid #E2E8F0; }
                .plage-header .badge-jour { background: #FEF3C7; color: #92400E; padding: 2px 8px; border-radius: 4px; font-size: 9px; margin-left: 8px; }
                .plage-header .badge-soir { background: #EDE9FE; color: #5B21B6; padding: 2px 8px; border-radius: 4px; font-size: 9px; margin-left: 8px; }
                
                table { width: 100%; border-collapse: collapse; }
                th { background: #F8FAFC; color: #475569; padding: 8px 10px; border-bottom: 2px solid #E2E8F0; font-size: 9px; text-align: left; text-transform: uppercase; letter-spacing: 0.5px; font-weight: bold; }
                td { padding: 8px 10px; border-bottom: 1px solid #F1F5F9; font-size: 9.5px; color: #334155; word-wrap: break-word; vertical-align: top; }
                tr:last-child td { border-bottom: none; }
                
                .badge { display: inline-block; padding: 2px 6px; border-radius: 4px; font-size: 8px; font-weight: bold; background: #EFF6FF; color: #1D4ED8; }
                
                .footer { margin-top: 30px; text-align: center; font-size: 9px; color: #94A3B8; border-top: 1px solid #E2E8F0; padding-top: 15px; }
            </style>
        </head>
        <body>

        <div class="header">
            <div class="header-left">
                <h1>UP-ROOMS</h1>
                <p>Universite de Parakou - Service de la Gestion des Emplois du Temps</p>
                <div class="subtitle">Planning d\'occupation des salles</div>
            </div>
            <div class="header-right">
                <div class="logo">UP</div>
            </div>
        </div>

        <div class="info-bar">
            <div class="info-item">
                <div class="info-label">Periode</div>
                <div class="info-value">Semaine 43 - Octobre 2026</div>
            </div>
            <div class="info-item">
                <div class="info-label">Total creneaux</div>
                <div class="info-value">' . $plannings->count() . ' seances</div>
            </div>
            <div class="info-item">
                <div class="info-label">Genere le</div>
                <div class="info-value">' . date('d/m/Y a H:i') . '</div>
            </div>
        </div>
        ';

        foreach ($groupes as $codeEntite => $items) {
            $couleur = $couleurs[explode(' ', $codeEntite)[0]] ?? '#64748B';
            $html .= '<div class="entite-card">';
            $html .= '<div class="entite-header" style="background-color:' . $couleur . ';">
                        ' . htmlspecialchars($codeEntite) . '
                        <span class="code">' . $items->count() . ' seances</span>
                      </div>';

            $matin = $items->filter(function($p) {
                return (int)substr($p->heure_debut, 0, 2) < 14;
            });
            $soir = $items->filter(function($p) {
                return (int)substr($p->heure_debut, 0, 2) >= 14;
            });

            // 👇 Matinée avec puce orange
            if ($matin->count() > 0) {
                $html .= '<div class="plage-header"><span style="color:#F59E0B;">&#9679;</span> Matinee <span class="badge-jour">07h - 14h</span></div>';
                $html .= $this->_buildTableForPlage($matin, '07h a 14h');
            }

            // 👇 Après-midi avec puce violette
            if ($soir->count() > 0) {
                $html .= '<div class="plage-header"><span style="color:#7C3AED;">&#9679;</span> Apres-midi <span class="badge-soir">14h - 19h</span></div>';
                $html .= $this->_buildTableForPlage($soir, '14h a 19h');
            }

            $html .= '</div>';
        }

        $html .= '
        <div class="footer">
            <p><strong>NB :</strong> L\'occupation d\'une salle rendue disponible pour cause d\'absence de l\'enseignant programme est subordonnee a l\'accord prealable du Service.</p>
            <p>Document genere automatiquement par le systeme UP-ROOMS - Universite de Parakou</p>
        </div>

        </body>
        </html>';

        $pdf = Pdf::loadHTML($html);
        return $pdf->download('planning_up_rooms_semaine43.pdf');
    }

    private function _buildTableForPlage($items, $plageLabel)
    {
        $html = '<table>';
        $html .= '<thead><tr>
                    <th style="width: 18%;">Salle</th>
                    <th style="width: 15%;">Filiere / Option</th>
                    <th style="width: 33%;">Matiere</th>
                    <th style="width: 10%;">Jour</th>
                    <th style="width: 14%;">Plage horaire</th>
                    <th style="width: 10%;">Activite</th>
                  </tr></thead><tbody>';

        $parSalle = $items->groupBy(function($p) {
            return $p->salle->nom ?? 'Salle inconnue';
        });
        
        foreach ($parSalle as $nomSalle => $coursList) {
            foreach ($coursList->groupBy('jour') as $jour => $coursJour) {
                $matiere = $coursJour->pluck('cours.matiere')->unique()->first() ?? 'Cours';
                $options = $coursJour->pluck('groupe.filiere')->filter()->unique()->implode(', ');
                if (empty($options)) $options = 'Tronc commun';

                $html .= '<tr>
                            <td><strong>' . htmlspecialchars($nomSalle) . '</strong></td>
                            <td>' . htmlspecialchars($options) . '</td>
                            <td>' . htmlspecialchars($matiere) . '</td>
                            <td>' . htmlspecialchars($jour) . '</td>
                            <td><span class="badge">' . $plageLabel . '</span></td>
                            <td>Cours</td>
                          </tr>';
            }
        }

        $html .= '</tbody></table>';
        return $html;
    }
}