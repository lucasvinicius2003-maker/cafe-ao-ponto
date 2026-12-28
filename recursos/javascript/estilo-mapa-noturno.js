/*
 * Estilo vetorial "noturno bronze" do mapa de contato — Café ao Ponto.
 * Fonte de dados: OpenFreeMap (esquema OpenMapTiles), sem chave de API.
 * Define window.estiloMapaNoturno, usado por contato.js em new maplibregl.Map({ style }).
 */
(function () {
    "use strict";

    const COR = {
        preto: "#080807",
        pretoSecundario: "#12100F",
        bronze: "#A66B3F",
        cobre: "#D69A62",
        dourado: "#E7B77B"
    };

    const FONTE = "openmaptiles";
    const FONTES_TEXTO = ["Noto Sans Regular"];
    const FONTES_TEXTO_NEGRITO = ["Noto Sans Bold"];

    // Largura por zoom, para as linhas das ruas.
    function larguraRua(z12, z16, z19) {
        return ["interpolate", ["exponential", 1.4], ["zoom"], 12, z12, 16, z16, 19, z19];
    }

    function classeEm(lista) {
        return ["in", ["get", "class"], ["literal", lista]];
    }

    // Duas camadas por grupo de ruas: brilho difuso (luz quente) + traço central.
    function camadasRuas(id, classes, cor, brilho, largura) {
        const filtro = ["all",
            ["==", ["geometry-type"], "LineString"],
            classeEm(classes),
            ["!=", ["get", "brunnel"], "tunnel"]
        ];
        return [
            {
                id: id + "-brilho",
                type: "line",
                source: FONTE,
                "source-layer": "transportation",
                filter: filtro,
                layout: { "line-cap": "round", "line-join": "round" },
                paint: {
                    "line-color": cor,
                    "line-opacity": brilho,
                    "line-blur": 4,
                    "line-width": larguraRua(largura[0] * 3, largura[1] * 3, largura[2] * 3)
                }
            },
            {
                id: id,
                type: "line",
                source: FONTE,
                "source-layer": "transportation",
                filter: filtro,
                layout: { "line-cap": "round", "line-join": "round" },
                paint: {
                    "line-color": cor,
                    "line-width": larguraRua(largura[0], largura[1], largura[2])
                }
            }
        ];
    }

    // Rampa de cor por altura do prédio (0, 20, 60 e 150 m).
    function corPredio(c) {
        return ["interpolate", ["linear"], ["coalesce", ["get", "render_height"], 12], 0, c[0], 20, c[1], 60, c[2], 150, c[3]];
    }

    const camadas = [
        { id: "fundo", type: "background", paint: { "background-color": COR.preto } },

        // Vegetação e parques: verde bem escuro.
        {
            id: "vegetacao",
            type: "fill",
            source: FONTE,
            "source-layer": "landcover",
            filter: classeEm(["wood", "grass", "wetland"]),
            paint: { "fill-color": "#121b14", "fill-opacity": 0.55 }
        },
        {
            id: "parques",
            type: "fill",
            source: FONTE,
            "source-layer": "landuse",
            filter: classeEm(["park", "pitch", "playground", "cemetery", "garden", "grass"]),
            paint: { "fill-color": "#142218", "fill-opacity": 0.75 }
        },
        {
            id: "parques-limite",
            type: "fill",
            source: FONTE,
            "source-layer": "park",
            paint: { "fill-color": "#142218", "fill-opacity": 0.3 }
        },

        // Áreas urbanas levemente mais claras que o fundo, para dar profundidade.
        {
            id: "uso-urbano",
            type: "fill",
            source: FONTE,
            "source-layer": "landuse",
            filter: classeEm(["residential", "suburb", "commercial", "retail", "industrial", "neighbourhood"]),
            paint: { "fill-color": "#16120f", "fill-opacity": 1 }
        },

        // Água escura.
        {
            id: "agua",
            type: "fill",
            source: FONTE,
            "source-layer": "water",
            paint: { "fill-color": "#0a1a1f" }
        },
        {
            id: "agua-rios",
            type: "line",
            source: FONTE,
            "source-layer": "waterway",
            paint: {
                "line-color": "#0a1a1f",
                "line-width": ["interpolate", ["linear"], ["zoom"], 10, 1, 17, 6]
            }
        },
        {
            id: "agua-reflexo",
            type: "line",
            source: FONTE,
            "source-layer": "water",
            paint: { "line-color": COR.bronze, "line-opacity": 0.42, "line-width": 1.1, "line-blur": 0.6 }
        },

        // Ruas: do mais discreto ao mais iluminado.
        ...camadasRuas("rua-servico", ["service", "track", "path", "pedestrian"], "#6a4a31", 0.1, [0.5, 1.1, 2.4]),
        ...camadasRuas("rua-local", ["minor", "tertiary"], "#b07a4c", 0.18, [0.8, 2.4, 6.5]),
        ...camadasRuas("rua-secundaria", ["secondary"], COR.bronze, 0.3, [0.9, 2.8, 8]),
        ...camadasRuas("rua-principal", ["primary"], COR.cobre, 0.36, [1.1, 3.4, 10]),
        ...camadasRuas("rua-expressa", ["trunk", "motorway"], COR.dourado, 0.4, [1.3, 3.8, 11]),

        // Pegada dos prédios em zoom mais aberto (antes da extrusão aparecer).
        {
            id: "predios-pegada",
            type: "fill",
            source: FONTE,
            "source-layer": "building",
            minzoom: 12,
            maxzoom: 14.5,
            paint: { "fill-color": "#3a2c20", "fill-opacity": 0.9 }
        },

        // Contorno dos prédios: dá definição mesmo onde o OpenStreetMap não tem altura.
        {
            id: "predios-contorno",
            type: "line",
            source: FONTE,
            "source-layer": "building",
            minzoom: 15,
            paint: {
                "line-color": COR.cobre,
                "line-opacity": 0.55,
                "line-width": ["interpolate", ["linear"], ["zoom"], 15, 0.5, 19, 1.4]
            }
        },

        // Prédios em 3D: altura real dos dados (render_height), cor por altura.
        {
            id: "predios-3d",
            type: "fill-extrusion",
            source: FONTE,
            "source-layer": "building",
            minzoom: 14,
            paint: {
                // Paredes mais claras conforme se aproxima, para não virarem blocos escuros.
                "fill-extrusion-color": [
                    "interpolate", ["linear"], ["zoom"],
                    15, corPredio(["#34291f", "#473629", "#684c37", "#9a6e48"]),
                    18, corPredio(["#54402f", "#6e5340", "#8f6a4c", "#c08a5a"])
                ],
                "fill-extrusion-height": ["coalesce", ["get", "render_height"], 12],
                "fill-extrusion-base": ["coalesce", ["get", "render_min_height"], 0],
                "fill-extrusion-opacity": 0.97,
                "fill-extrusion-vertical-gradient": true
            }
        },

        // Nomes: ruas, bairros, cidades e águas.
        {
            id: "nomes-ruas",
            type: "symbol",
            source: FONTE,
            "source-layer": "transportation_name",
            minzoom: 14.5,
            filter: ["==", ["geometry-type"], "LineString"],
            layout: {
                "symbol-placement": "line",
                "text-field": ["coalesce", ["get", "name:pt"], ["get", "name"]],
                "text-font": FONTES_TEXTO,
                "text-size": ["interpolate", ["linear"], ["zoom"], 14.5, 10, 18, 13],
                "text-letter-spacing": 0.04,
                "text-max-angle": 30
            },
            paint: {
                "text-color": "#d9b48a",
                "text-halo-color": COR.preto,
                "text-halo-width": 1.6
            }
        },
        {
            id: "numeros-casas",
            type: "symbol",
            source: FONTE,
            "source-layer": "housenumber",
            minzoom: 17,
            layout: {
                "text-field": ["get", "housenumber"],
                "text-font": FONTES_TEXTO,
                "text-size": 10
            },
            paint: { "text-color": "#cfa77c", "text-halo-color": COR.preto, "text-halo-width": 1.2 }
        },
        {
            id: "nomes-lugares",
            type: "symbol",
            source: FONTE,
            "source-layer": "poi",
            minzoom: 16.5,
            layout: {
                "text-field": ["coalesce", ["get", "name:pt"], ["get", "name"]],
                "text-font": FONTES_TEXTO,
                "text-size": 10.5,
                "text-anchor": "top",
                "text-offset": [0, 0.4],
                "text-max-width": 7,
                "text-optional": true
            },
            paint: { "text-color": "#e2bc90", "text-halo-color": COR.preto, "text-halo-width": 1.4 }
        },
        {
            id: "nomes-agua",
            type: "symbol",
            source: FONTE,
            "source-layer": "water_name",
            layout: {
                "text-field": ["coalesce", ["get", "name:pt"], ["get", "name"]],
                "text-font": FONTES_TEXTO,
                "text-size": 11,
                "text-letter-spacing": 0.1
            },
            paint: { "text-color": "#6fa6a8", "text-halo-color": COR.preto, "text-halo-width": 1.4 }
        },
        {
            id: "nomes-bairros",
            type: "symbol",
            source: FONTE,
            "source-layer": "place",
            minzoom: 12,
            filter: classeEm(["suburb", "neighbourhood", "quarter", "hamlet"]),
            layout: {
                "text-field": ["coalesce", ["get", "name:pt"], ["get", "name"]],
                "text-font": FONTES_TEXTO_NEGRITO,
                "text-size": ["interpolate", ["linear"], ["zoom"], 12, 10, 17, 14],
                "text-transform": "uppercase",
                "text-letter-spacing": 0.14,
                "text-max-width": 8,
                "icon-image": "chip-bronze",
                "icon-text-fit": "both",
                "icon-text-fit-padding": [3, 7, 3, 7]
            },
            paint: {
                "text-color": "#efd2ac",
                "text-halo-color": COR.preto,
                "text-halo-width": 0.5
            }
        },
        {
            id: "nomes-cidades",
            type: "symbol",
            source: FONTE,
            "source-layer": "place",
            filter: classeEm(["city", "town", "village"]),
            layout: {
                "text-field": ["coalesce", ["get", "name:pt"], ["get", "name"]],
                "text-font": FONTES_TEXTO_NEGRITO,
                "text-size": ["match", ["get", "class"], "city", 18, "town", 15, 13],
                "text-letter-spacing": 0.06,
                "text-max-width": 9,
                "icon-image": "chip-bronze",
                "icon-text-fit": "both",
                "icon-text-fit-padding": [4, 9, 4, 9]
            },
            paint: {
                "text-color": "#f6dfbf",
                "text-halo-color": COR.preto,
                "text-halo-width": 0.5
            }
        }
    ];

    window.estiloMapaNoturno = {
        version: 8,
        name: "Café ao Ponto — Noturno Bronze",
        glyphs: "https://tiles.openfreemap.org/fonts/{fontstack}/{range}.pbf",
        // Iluminação quente e suave sobre os volumes dos prédios.
        light: { anchor: "viewport", color: COR.dourado, intensity: 0.5, position: [1.4, 215, 38] },
        sources: {
            [FONTE]: {
                type: "vector",
                url: "https://tiles.openfreemap.org/planet",
                attribution: '<a href="https://openfreemap.org" target="_blank" rel="noopener noreferrer">OpenFreeMap</a> ' +
                    '<a href="https://www.openmaptiles.org/" target="_blank" rel="noopener noreferrer">&copy; OpenMapTiles</a> ' +
                    'Data from <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener noreferrer">OpenStreetMap</a>'
            }
        },
        layers: camadas
    };
})();
