<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MCPController extends Controller
{
    public function entry(Request $request)
    {
        $method = $request->get('method'); /*
            - L'avantage est que le framewrok est capable de parser la requête et de la transformer en un objet Request, ce qui permet d'accéder facilement aux données de la requête.
        */
        $params = $request->get('params'); // Récupère tous les paramètres de la requête
        Log::info((string)$request->getContent()); // Log la requête complète pour le debug
        switch($method) {
            case 'initialize':
                return $this->initialize($request);
            case 'resources/list':
                return $this->resourcesList($request);
            case 'resources/read':
                $url = $params['uri'];
                return $this->resourcesRead($request, $url);
            case 'tools/list':
                return $this->toolsList($request);
            case 'tools/call':
                $name = $params['name'];
                switch($name) {
                    case 'path_find':
                        return $this->findPath($request, ...$params['arguments']); // '...$params['arguments']' tous les arguments qui sont passés
                    case 'time_find':
                        return $this->findTimes($request, ...$params['arguments']);
                }
            case 'prompts/list':
                return $this->promptsList($request);
            case 'prompts/get':
                $name = $params['name'];
                switch($name) {
                    case 'path_prompt':
                        return $this->promptsGet($request, $name, ...$params['arguments']);
                }


            case 'resources/templates/list':
                return [
                    'jsonrpc' => '2.0',
                    'id'      => $request->input('id'),
                    'result'  => [
                        'resourceTemplates' => [],
                    ],
                ];
        }
    }

    private function initialize(Request $request)
    {
        $serverInfo = [
            "name" => "trameway-montpellier",
            "version" => "1.0.0"
        ];
        return [
            "jsonrpc" => "2.0",
            "id" => (int)$request->get('id'), // l'id qu'on aura reçu au niveau de la requête, pour que le client puisse faire le lien entre la requête et la réponse
            "result" => [

                "protocolVersion" => "2025-06-18",
                "serverInfo" => $serverInfo,

                "resultType" => "complete",
                "supportedVersions" => ["2026-07-28"], // Le numéro de version du protocole que le serveur supporte, ici on met la dernière version disponible
                "capabilities" => [ // Les outils qu'on va supporter
                    "tools" => [
                        "listChanged" => true 
                    ], // !!
                    "resources" => [
                        "listChanged" => false // Permet de dire si la liste va changer ou non dans le futur, 'true' par défaut
                    ], // !! retiré, ou new \stdClass() si tu les gères
                    "prompts" => [
                        "listChanged" => true 
                    ]
                ],
                "_meta" => [
                    "io.modelcontextprotocol/serverInfo" => $serverInfo // Pour donner des informations sur le serveur, comme le nom et la version
                ],
                "ttlMs" => 3600000, // !!
                "cacheScope" => "public" // !!
            ]
        ];
    }

    private function resourcesList(Request $request)
    {
        return [
            "jsonrpc" => "2.0",
            "id" => (int)$request->get('id'),
            "result" => [
                // "resultType" => "complete",
                "resources" => [ // Pour lister l'ensemble des ressources qui sont des objets qui contiendront une 'uri' qui sera une url avec un protocole suivi du chemin
                    [
                        "uri" => "file:///stations.md", // 'stations.md' pour lui donner par ex la liste des stations trameway de Montpellier, le fichier peut être n'importe où vu que l'uri n'est qu'un identifiant, le client ne va jamais chercher ce fichier lui-même sur ton disque, quand il veut le contenu, il envoie une requête `resources/read` avec cette URI et c'est ton serveur qui décide quel fichier lire et renvoie son contenu
                        "name" => "stations.md", // Le nom du fichier
                        "title" => "Liste des stations de Trameway de Montpellier", // Important car l'ia va listé les ressources et aura besoin de ce titre pour savoir quand est ce qu'elle va devoir les utilisés
                        "description" => "Liste des stations de Trameway de Montpellier", // Une long si on en a
                        "mimeType" => "text/markdown", // Le type de fichier ex 'text/x-rust' permet à l'ia de comprendre comment est qu'elle doit le parser
                        /*
                        "icons": [
                            {
                                "src": "https://example.com/rust-file-icon.png",
                                "mimeType": "image/png",
                                "sizes": ["48x48"]
                            }
                        ]
                        */
                    ]
                ],
                /*
                "nextCursor": "next-page-cursor", -- Dans le cas ou on a un système de pagination, il peut être utilisé par le client mcp pour ensuite refaire une requête et obtenir la page suivante
                */
                // "ttlMs" => 300000,
                // "cacheScope" => "public"
            ]
        ];
    }

    private function resourcesRead(Request $request, string $url)
    {
        return [
            "jsonrpc" => "2.0",
            "id" => (int)$request->get('id'),
            "result" => [
                // "resultType" => "complete",
                "contents" => [
                    [
                        "uri" => $url,
                        // "name" => "stations.md", -- n'était pas sur la doc
                        // "title" => "Liste des stations de Trameway de Montpellier" !!
                        "mimeType" => "text/markdown",
                        "text" => Post::all()->map(fn($post) => "- {$post['title']}")->implode("\n") // Le contenu du fichier, qui va être lu par l'ia pour pouvoir déduire ce qu'on veut, on peut avoir des fichiers qui sont dynamque(ici les stations de tramway viennet de la base de données) :: Station::stations()->map(fn($station) => "- {$station}")->implode(..) -- On récupère la liste des stations pour générer une liste séparé par saut de ligne
                    ]
                ],
                "ttlMs" => 60000,
                "cacheScope" => "private"
            ]
        ];
    }

    private function toolsList(Request $request)
    {
        return [
            "jsonrpc" => "2.0",
            "id" => (int)$request->get('id'),
            "result" => [
                // "resultType" => "complete",
                "tools" => [ // La liste des outils 
                    [
                        "name" => "path_find",
                        "title" => "Itinéraire de Tramway entre 2 arrêts",
                        "description" => "Retrouve la liste des stations de tramway à parcourrir entre 2 arrêts de Tramway",
                        "inputSchema" => [ // Représente le schema de données que l'ia devra générer pour pouvoir intéroger notre fonction 'path_find', un peu comme le 'openapi'
                            "type" => "object", // Il faut que le 1er élément soit toujours de type objet !! vu qu'avec un tableau ça à l'air de merdé avec certains modèle
                            "properties" => [
                                "start" => [
                                    "type" => "string",
                                    "description" => "Station de départ (ex: Port marianne)"
                                ],
                                "end" => [
                                    "type" => "string",
                                    "description" => "Station d'\arrivée (ex: Comédie)"
                                ]
                            ],
                            "required" => ["start", "end"] // Les champs requis
                        ],
                        /*
                        "icons" => [
                            [
                                "src" => "https://example.com/weather-icon.png",
                                "mimeType" => "image/png",
                                "sizes" => ["48x48"]
                            ]
                        ]
                        */
                        "outputSchema" => [
                            "type" => "object",
                            "properties" => [
                                "stations" => [
                                    "type" => "array",
                                    "items" => [
                                        "type" => "object",
                                        "properties" => [
                                            "name" => [
                                                "type" => "string",
                                                "description" => "Nom de la station de tramway"
                                            ],
                                            "line" => [
                                                "type" => "number",
                                                "description" => "Id de la ligne de tramway"
                                            ],
                                            "id" => [
                                                "type" => "number",
                                                "description" => "Id de la station de tramway"
                                            ],
                                        ],
                                        "required" => ["name", "line", "id"]
                                    ]
                                ]
                            ],
                            "required" => ["stations"]
                        ], // Puis on verra si le schema est valide dans le mcp debug
                    ],
                    [ // Un nouvel outil qui nous donne les horaires des différents tramway
                        "name" => "time_find",
                        "title" => "Horaire des stations de Tramway",
                        "description" => "Trouve les horaires de départ d'une station de tramway",
                        "inputSchema" => [
                            "type" => "object",
                            "properties" => [
                                "line_id" => [
                                    "type" => "number",
                                    "description" => "Id de la ligne de tramway"
                                ],
                                "station_id" => [
                                    "type" => "number",
                                    "description" => "Id de la station de tramway"
                                ]
                            ],
                            "required" => ["line_id", "station_id"]
                        ],
                        "outputSchema" => [
                            "type" => "object",
                            "properties" => [
                                "times" => [
                                    "type" => "array",
                                    "items" => [
                                        "type" => "string",
                                        "description" => "Horaire de départ du tramway (ex: '10:00')"
                                    ]
                                ]
                            ],
                            "required" => ["times"]
                        ],
                    ]
                ],
                // "nextCursor" => "next-page-cursor",
                "ttlMs" => 300000,
                "cacheScope" => "public"
            ]
        ];
    }

    private function findPath(Request $request, string $start, string $end)
    {
        // $stations = Station::shortesPath($start, $end); -- Le chemin entre 2 stations c'est la logique métier et dépend du mcp qu'on veut faire, un filtre en quelque sorte
        $content = [
            'stations' => [
                ['name' => 'Port Marianne', 'line' => 1, 'id' => 12],
                ['name' => 'Rives du Lez', 'line' => 1, 'id' => 13],
                ['name' => 'Comédie', 'line' => 1, 'id' => 18]
            ]
        ];

        return [
            "jsonrpc" => "2.0",
            "id" => (int)$request->get('id'),
            "result" => [
                // "resultType" => "complete",
                "content" => [
                    [
                       "type" => "text",
                        "text" => json_encode($content, JSON_UNESCAPED_UNICODE) // collect($stations)->map(fn(array $station) => "- {$station['name']}")->implode("\n") -- mapé dessus pour récupérer juste le nom des stations et on implode par pseudo ligne sous forme de liste, Ou.. on peut aussi lui donner des données structurées via la clé 'structuredContent' ..  Le `JSON_UNESCAPED_UNICODE` évite que « Comédie » devienne `Com\u00e9die` dans le texte lu par l'IA
                    ]
                ],
                "structuredContent" => $content,
                // "structuredContent" => [
                //     "stations" => "La liste structuré des stations"
                // ], // "stations" est un objet et on lui passe la liste des stations '$stations' dans ce cas il faudra dans la partie 'content' - 'text' lui passer un json 'json_encode(['stations' => $stations])', puis quand on va exécuter l'outil sur l'interface on aura un résultat sous forme de json mais si on décide de faire ça il va falloir modifié là ou liste les outils 'toolsList' de faire en sorte de lui donner le schema qu'on vas avoir en sortie 'outputSchema' (mais si on le déclare, À partir de ce moment, le protocole exige que chaque résultat de l'outil contienne un champ `structuredContent` conforme à ce schéma), c'est important, ça permettra au client de validé que la reponse du serveur est correcte et aussi de mieux comprendre les propriétés dans notre sortie via le 
                "isError" => false
            ]
        ];
    }

    private function findTimes(Request $request, int $line_id, string $station_id)
    {
        $content = [
            'times' => [
                '10:00',
                '20:05'
            ] // Station::stationTimes($line_id, $station_id); -- Les horaires de tramway de la ligne et station demandé
        ];
        return [
            "jsonrpc" => "2.0",
            "id" => (int)$request->get('id'),
            "result" => [
                // "resultType" => "complete",
                "content" => [
                    [
                       "type" => "text",
                        "text" => json_encode($content)
                    ]
                ],
                "structuredContent" => $content,
                "isError" => false
            ]
        ];
    }

    private function promptsList(Request $request)
    {
        return [
            "jsonrpc" => "2.0",
            "id" => (int)$request->get('id'),
            "result" => [
                // "resultType" => "complete",
                "prompts" => [
                    [
                        "name" => "path_prompt",
                        "title" => "Itinéraire de Tramway",
                        "description" => "",
                        "arguments" => [ // Les arguments
                            [
                                "name" => "start",
                                "description" => "Station de départ",
                                "required" => true
                            ],
                            [
                                "name" => "end",
                                "description" => "Station d'arrivée",
                                "required" => true
                            ]
                        ]
                        /*
                        "icons": [
                            {
                                "src": "https://example.com/review-icon.svg",
                                "mimeType": "image/svg+xml",
                                "sizes": ["any"]
                            }
                        ]
                        */
                    ]
                ],
                // "nextCursor" => "next-page-cursor",
                "ttlMs" => 600000,
                "cacheScope" => "public"
            ]
        ];
    }

    private function promptsGet(Request $request, string $name, ...$args)
    {
        $start = $args['start'] ?? '';
        $end = $args['end'] ?? '';

        return [
            "jsonrpc" => "2.0",
            "id" => (int)$request->get('id'),
            "result" => [
                // "resultType" => "complete",
                "description" => "Trajet de tramway",
                "messages" => [ // Le prompt qui va être donné à l'utilisateur et qui va être réutilisé
                    [
                        "role" => "user",
                        "content" => [
                            "type" => "text",
                            "text" => <<<PROMPT
Génère une liste des stations entre "$start" et "$end" et donne moi l'heure de départ et écrit moi ça dans le fichier README.md
PROMPT
                        ]
                    ]
                ]
            ]
        ];
    }

}
