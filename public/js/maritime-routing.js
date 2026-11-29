/**
 * GoTrace Maritime Routing Engine (Real Ocean Sea Lanes & Water Corridors)
 * Converts straight Euclidean routes into authentic maritime shipping routes
 * that strictly navigate through navigable waters, straits, canals, and oceans.
 */
(function(window) {
    'use strict';

    // 1. Master Nautical Sea Waypoint Network (Lat, Lng)
    const NAUTICAL_NODES = {
        // --- Indonesian Waters & Malacca Strait ---
        'MDN_PORT': [3.7854, 98.6836],      // Belawan Port (Medan)
        'MDN_OFF': [4.10, 99.10],          // Offshore Belawan
        'MALACCA_N': [5.20, 97.80],        // Malacca Strait North
        'ACEH_OFF': [5.85, 95.30],         // Sabang / Weh Island Gate
        'MALACCA_M': [3.20, 100.80],       // Central Malacca Strait
        'MALACCA_S': [2.00, 102.20],       // South Malacca Strait (Melaka / Dumai)
        'MALACCA_EXIT': [1.35, 103.40],    // Tanjung Piai (Strait Exit)
        'SIN_PORT': [1.2644, 103.8403],    // Port of Singapore
        'SIN_STRAIT': [1.22, 103.85],      // Singapore Strait
        'RIAU_N': [1.25, 104.35],          // Horsburgh / East Batam Passage
        'RIAU_S': [0.50, 104.60],          // Lingga Islands Sea Corridor
        'BANGKA_N': [-0.80, 105.10],       // North Entrance Bangka Strait
        'BANGKA_M': [-2.10, 105.30],       // Bangka Strait (Muntok)
        'BANGKA_S': [-3.30, 106.10],       // South Exit Bangka Strait
        'JAVA_NW': [-4.80, 106.80],        // Java Sea West
        'JKT_OFF': [-5.85, 106.88],        // Jakarta Bay Roadstead
        'JKT_PORT': [-6.1018, 106.8837],   // Tanjung Priok Container Terminal
        'JAVA_M': [-5.60, 110.50],         // Central Java Sea (Karimunjawa)
        'JAVA_E': [-6.80, 113.20],         // East Java Sea (Madura Strait)
        'LOMBOK_S': [-8.80, 115.80],       // Lombok Strait
        
        // --- Australian Maritime Highway ---
        'TIMOR_SEA': [-11.0, 125.0],       // Timor Sea
        'ARAFURA': [-10.8, 135.0],         // Arafura Sea
        'TORRES': [-10.5, 142.2],          // Torres Strait
        'CORAL_SEA': [-16.0, 148.0],       // Coral Sea Passage
        'QLD_COAST': [-23.0, 152.5],       // Queensland Offshore Corridor
        'BRISBANE_OFF': [-27.0, 153.8],    // Offshore Brisbane
        'NSW_COAST': [-31.5, 153.2],       // New South Wales Coast
        'SYD_OFF': [-33.85, 151.35],       // Sydney Heads Approach
        'SYD_PORT': [-33.9712, 151.2167],  // Port Botany (Sydney)

        // --- East Asian Sea Corridors ---
        'SHA_PORT': [31.2304, 121.4737],   // Port of Shanghai (Yangshan)
        'SHA_OFF': [31.00, 122.60],        // Hangzhou Bay / Outer Yangshan
        'ECS_N': [28.50, 122.80],          // East China Sea North
        'TAIWAN_N': [25.50, 120.50],       // Taiwan Strait North
        'TAIWAN_S': [23.00, 118.50],       // Taiwan Strait South
        'SCS_N': [20.00, 115.50],          // South China Sea North
        'SCS_M': [13.00, 112.00],          // South China Sea Central
        'SCS_S': [5.00, 107.00],           // South China Sea South (Natuna)
        'SCS_SW': [2.50, 105.00],          // Singapore Entry Approach
        'JAPAN_OSUMI': [30.50, 131.20],    // Osumi Strait (South Kyushu)
        'JAPAN_PAC': [33.50, 138.50],      // South Honshu Pacific Departure

        // --- Transpacific Great-Circle Highway (Asia to US West Coast) ---
        // Longitudes continue eastward beyond 180° for seamless Pacific Leaflet rendering
        'PAC_1': [37.0, 150.0],
        'PAC_2': [40.0, 165.0],
        'PAC_3': [41.5, 180.0],            // International Date Line
        'PAC_4': [41.0, 195.0],            // 165°W
        'PAC_5': [39.0, 210.0],            // 150°W
        'PAC_6': [36.5, 225.0],            // 135°W
        'PAC_7': [34.5, 235.0],            // 125°W
        'LAX_OFF': [33.70, 241.50],        // Offshore San Pedro Bay (118.5°W)
        'LAX_PORT': [33.7432, 241.7327],   // Port of Los Angeles Pier 400

        // --- Maritime Silk Road (Indian Ocean, Red Sea & Suez Canal) ---
        'ANDAMAN': [6.00, 94.00],          // Andaman Sea Gate
        'BAY_BENGAL': [5.80, 87.00],       // Bay of Bengal Shipping Lane
        'SRI_LANKA': [5.70, 80.50],        // Dondra Head (Sri Lanka South)
        'CMB_PORT': [6.9497, 79.8437],     // Port of Colombo
        'ARABIAN_E': [8.50, 72.00],        // Arabian Sea East
        'ARABIAN_W': [11.50, 60.00],       // Arabian Sea West
        'SOCOTRA_OFF': [12.80, 54.00],     // Socotra Channel
        'GULF_ADEN_E': [12.80, 48.50],     // Gulf of Aden East
        'GULF_ADEN_W': [12.50, 44.50],     // Gulf of Aden West
        'BAB_EL_MANDEB': [12.60, 43.35],   // Bab-el-Mandeb Chokepoint
        'RED_SEA_S': [15.50, 41.80],       // Red Sea South
        'RED_SEA_M': [21.50, 38.00],       // Red Sea Central
        'RED_SEA_N': [27.50, 34.20],       // Gulf of Suez South Gate
        'SUEZ_S': [29.9737, 32.5599],      // Suez Canal South (Suez Port)
        'SUEZ_MID': [30.60, 32.35],        // Great Bitter Lake (Canal Convoy)
        'SUEZ_N': [31.26, 32.31],          // Port Said (Canal North)

        // --- Mediterranean Sea & European Waters ---
        'MED_E': [33.50, 28.50],           // Eastern Mediterranean
        'MED_CRETE': [34.50, 24.50],       // South of Crete
        'MED_M': [36.00, 17.00],           // Ionian Sea Corridor
        'MED_SICILY': [37.20, 11.50],      // Sicily Strait (Pantelleria)
        'MED_W': [37.20, 3.50],            // Western Mediterranean
        'MED_ALBORAN': [36.20, -2.50],     // Alboran Sea
        'GIBRALTAR': [35.95, -5.55],       // Strait of Gibraltar
        'PORTUGAL_SW': [36.80, -9.20],     // Cape St. Vincent
        'PORTUGAL_W': [40.00, -9.80],      // Off Lisbon / Porto
        'SPAIN_NW': [43.50, -9.50],        // Cape Finisterre
        'BAY_BISCAY': [46.50, -6.50],      // Bay of Biscay Passage
        'ENG_CHANNEL_W': [49.50, -3.50],   // English Channel West Entry
        'ENG_CHANNEL_M': [50.20, -0.50],   // English Channel Mid
        'DOVER': [51.15, 1.60],            // Dover Strait
        'NORTH_SEA_S': [51.90, 3.20],      // Southern North Sea
        'RTM_PORT': [51.9054, 4.4666],     // Port of Rotterdam (Maasvlakte)
        'GERMAN_BIGHT': [54.00, 7.80],     // German Bight (Helgoland)
        'ELBE': [53.95, 8.60],             // Elbe River Estuary (Cuxhaven)
        'HAM_PORT': [53.5353, 9.9872]      // Port of Hamburg Terminal
    };

    // 2. Maritime Connectivity Graph (Navigable Sea Corridors)
    const NAUTICAL_EDGES = [
        // Belawan to Singapore & Java Sea
        ['MDN_PORT', 'MDN_OFF'],
        ['MDN_OFF', 'MALACCA_N'],
        ['MDN_OFF', 'MALACCA_M'],
        ['MALACCA_N', 'ACEH_OFF'],
        ['MALACCA_N', 'MALACCA_M'],
        ['MALACCA_M', 'MALACCA_S'],
        ['MALACCA_S', 'MALACCA_EXIT'],
        ['MALACCA_EXIT', 'SIN_STRAIT'],
        ['SIN_PORT', 'SIN_STRAIT'],
        ['SIN_STRAIT', 'RIAU_N'],
        ['RIAU_N', 'RIAU_S'],
        ['RIAU_S', 'BANGKA_N'],
        ['BANGKA_N', 'BANGKA_M'],
        ['BANGKA_M', 'BANGKA_S'],
        ['BANGKA_S', 'JAVA_NW'],
        ['JAVA_NW', 'JKT_OFF'],
        ['JKT_OFF', 'JKT_PORT'],

        // Java Sea to East & Australia
        ['JKT_OFF', 'JAVA_M'],
        ['JAVA_M', 'JAVA_E'],
        ['JAVA_E', 'LOMBOK_S'],
        ['LOMBOK_S', 'TIMOR_SEA'],
        ['TIMOR_SEA', 'ARAFURA'],
        ['ARAFURA', 'TORRES'],
        ['TORRES', 'CORAL_SEA'],
        ['CORAL_SEA', 'QLD_COAST'],
        ['QLD_COAST', 'BRISBANE_OFF'],
        ['BRISBANE_OFF', 'NSW_COAST'],
        ['NSW_COAST', 'SYD_OFF'],
        ['SYD_OFF', 'SYD_PORT'],

        // Singapore to East Asia (South China Sea Highway)
        ['RIAU_N', 'SCS_SW'],
        ['SCS_SW', 'SCS_S'],
        ['SCS_S', 'SCS_M'],
        ['SCS_M', 'SCS_N'],
        ['SCS_N', 'TAIWAN_S'],
        ['TAIWAN_S', 'TAIWAN_N'],
        ['TAIWAN_N', 'ECS_N'],
        ['ECS_N', 'SHA_OFF'],
        ['SHA_OFF', 'SHA_PORT'],

        // East Asia to Pacific Ocean Shipping Highway
        ['SHA_OFF', 'JAPAN_OSUMI'],
        ['ECS_N', 'JAPAN_OSUMI'],
        ['JAPAN_OSUMI', 'JAPAN_PAC'],
        ['JAPAN_PAC', 'PAC_1'],
        ['PAC_1', 'PAC_2'],
        ['PAC_2', 'PAC_3'],
        ['PAC_3', 'PAC_4'],
        ['PAC_4', 'PAC_5'],
        ['PAC_5', 'PAC_6'],
        ['PAC_6', 'PAC_7'],
        ['PAC_7', 'LAX_OFF'],
        ['LAX_OFF', 'LAX_PORT'],

        // Malacca / Aceh to Indian Ocean, Suez & Europe
        ['ACEH_OFF', 'ANDAMAN'],
        ['ANDAMAN', 'BAY_BENGAL'],
        ['BAY_BENGAL', 'SRI_LANKA'],
        ['SRI_LANKA', 'CMB_PORT'],
        ['SRI_LANKA', 'ARABIAN_E'],
        ['ARABIAN_E', 'ARABIAN_W'],
        ['ARABIAN_W', 'SOCOTRA_OFF'],
        ['SOCOTRA_OFF', 'GULF_ADEN_E'],
        ['GULF_ADEN_E', 'GULF_ADEN_W'],
        ['GULF_ADEN_W', 'BAB_EL_MANDEB'],
        ['BAB_EL_MANDEB', 'RED_SEA_S'],
        ['RED_SEA_S', 'RED_SEA_M'],
        ['RED_SEA_M', 'RED_SEA_N'],
        ['RED_SEA_N', 'SUEZ_S'],
        ['SUEZ_S', 'SUEZ_MID'],
        ['SUEZ_MID', 'SUEZ_N'],
        ['SUEZ_N', 'MED_E'],
        ['MED_E', 'MED_CRETE'],
        ['MED_CRETE', 'MED_M'],
        ['MED_M', 'MED_SICILY'],
        ['MED_SICILY', 'MED_W'],
        ['MED_W', 'MED_ALBORAN'],
        ['MED_ALBORAN', 'GIBRALTAR'],
        ['GIBRALTAR', 'PORTUGAL_SW'],
        ['PORTUGAL_SW', 'PORTUGAL_W'],
        ['PORTUGAL_W', 'SPAIN_NW'],
        ['SPAIN_NW', 'BAY_BISCAY'],
        ['BAY_BISCAY', 'ENG_CHANNEL_W'],
        ['ENG_CHANNEL_W', 'ENG_CHANNEL_M'],
        ['ENG_CHANNEL_M', 'DOVER'],
        ['DOVER', 'NORTH_SEA_S'],
        ['NORTH_SEA_S', 'RTM_PORT'],
        ['NORTH_SEA_S', 'GERMAN_BIGHT'],
        ['GERMAN_BIGHT', 'ELBE'],
        ['ELBE', 'HAM_PORT']
    ];

    // Helper: Haversine distance in km
    function haversineDistance(c1, c2) {
        const toRad = Math.PI / 180;
        const lat1 = c1[0], lng1 = (c1[1] > 180) ? c1[1] - 360 : c1[1];
        const lat2 = c2[0], lng2 = (c2[1] > 180) ? c2[1] - 360 : c2[1];
        
        const dLat = (lat2 - lat1) * toRad;
        const dLng = (lng2 - lng1) * toRad;
        const a = Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                  Math.cos(lat1 * toRad) * Math.cos(lat2 * toRad) *
                  Math.sin(dLng / 2) * Math.sin(dLng / 2);
        return 6371 * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    }

    // Build Graph Adjacency List with Edge Weights
    const ADJACENCY = {};
    for (const k in NAUTICAL_NODES) {
        ADJACENCY[k] = [];
    }
    for (let i = 0; i < NAUTICAL_EDGES.length; i++) {
        const u = NAUTICAL_EDGES[i][0];
        const v = NAUTICAL_EDGES[i][1];
        if (NAUTICAL_NODES[u] && NAUTICAL_NODES[v]) {
            const w = haversineDistance(NAUTICAL_NODES[u], NAUTICAL_NODES[v]);
            ADJACENCY[u].push({ node: v, weight: w });
            ADJACENCY[v].push({ node: u, weight: w });
        }
    }

    // Dijkstra Shortest Path on Sea Graph
    function dijkstraPath(startKey, endKey) {
        if (startKey === endKey) return [NAUTICAL_NODES[startKey]];

        const dist = {};
        const prev = {};
        const unvisited = new Set(Object.keys(NAUTICAL_NODES));

        for (const k in NAUTICAL_NODES) {
            dist[k] = Infinity;
            prev[k] = null;
        }
        dist[startKey] = 0;

        while (unvisited.size > 0) {
            let minNode = null;
            let minVal = Infinity;
            unvisited.forEach(node => {
                if (dist[node] < minVal) {
                    minVal = dist[node];
                    minNode = node;
                }
            });

            if (!minNode || minNode === endKey || minVal === Infinity) break;
            unvisited.delete(minNode);

            const neighbors = ADJACENCY[minNode] || [];
            for (let i = 0; i < neighbors.length; i++) {
                const neighbor = neighbors[i].node;
                if (!unvisited.has(neighbor)) continue;
                const alt = dist[minNode] + neighbors[i].weight;
                if (alt < dist[neighbor]) {
                    dist[neighbor] = alt;
                    prev[neighbor] = minNode;
                }
            }
        }

        const path = [];
        let curr = endKey;
        while (curr !== null) {
            path.unshift(NAUTICAL_NODES[curr]);
            curr = prev[curr];
        }

        return (path.length >= 1 && path[0] === NAUTICAL_NODES[startKey]) ? path : null;
    }

    // Find nearest sea node to a given coordinate
    function findNearestSeaNode(coord, preferPacific) {
        let bestKey = null;
        let bestDist = Infinity;
        const targetLng = coord[1];

        for (const key in NAUTICAL_NODES) {
            const nodeCoord = NAUTICAL_NODES[key];
            
            // If evaluating a Pacific route, prefer Pacific node coordinates
            let d = haversineDistance(coord, nodeCoord);
            if (preferPacific && key.startsWith('PAC_')) {
                d *= 0.7; // slight bias to catch Pacific highway
            }

            if (d < bestDist) {
                bestDist = d;
                bestKey = key;
            }
        }
        return { key: bestKey, dist: bestDist };
    }

    // Generates genuine ocean waterway waypoints between two coordinates
    function getSegmentSeaRoute(fromCoord, toCoord) {
        const rawDist = haversineDistance(fromCoord, toCoord);
        if (rawDist < 60) {
            return [fromCoord, toCoord];
        }

        // Detect if this is an East-bound or West-bound Transpacific route
        // (Asia/Oceania lng > 90° and Americas lng < -30°, or vice versa)
        const isPacificEastbound = (fromCoord[1] > 90 && toCoord[1] < -30);
        const isPacificWestbound = (fromCoord[1] < -30 && toCoord[1] > 90);
        const isPacific = isPacificEastbound || isPacificWestbound;

        const startNearest = findNearestSeaNode(fromCoord, isPacific);
        const endNearest = findNearestSeaNode(toCoord, isPacific);

        if (!startNearest.key || !endNearest.key) {
            return [fromCoord, toCoord];
        }

        const path = dijkstraPath(startNearest.key, endNearest.key);
        if (!path || path.length === 0) {
            return [fromCoord, toCoord];
        }

        // Build composite segment
        const result = [];
        let startPt = fromCoord;
        if (isPacific && startPt[1] < -30) {
            startPt = [startPt[0], startPt[1] + 360];
        }
        result.push(startPt);

        for (let i = 0; i < path.length; i++) {
            let pt = path[i];
            // If route crosses the Pacific, preserve continuous coordinates (> 180)
            if (isPacific && pt[1] < 0) {
                pt = [pt[0], pt[1] + 360];
            }
            result.push(pt);
        }

        let finalTo = toCoord;
        if (isPacific && finalTo[1] < -30) {
            finalTo = [finalTo[0], finalTo[1] + 360];
        }
        result.push(finalTo);

        return result;
    }

    // Public API: Generate full continuous maritime route from milestone points
    function getSeaRoute(milestones) {
        if (!milestones || milestones.length < 2) {
            return milestones || [];
        }

        const fullRoute = [];
        for (let i = 0; i < milestones.length - 1; i++) {
            const start = milestones[i];
            const end = milestones[i + 1];
            const segment = getSegmentSeaRoute(start, end);

            for (let j = 0; j < segment.length; j++) {
                // Avoid consecutive duplicates
                if (fullRoute.length > 0) {
                    const last = fullRoute[fullRoute.length - 1];
                    if (Math.abs(last[0] - segment[j][0]) < 0.0001 && Math.abs(last[1] - segment[j][1]) < 0.0001) {
                        continue;
                    }
                }
                fullRoute.push(segment[j]);
            }
        }

        return fullRoute;
    }

    // Expose to window
    window.GoTraceMaritime = {
        getSeaRoute: getSeaRoute,
        getSegmentSeaRoute: getSegmentSeaRoute,
        nodes: NAUTICAL_NODES
    };

})(window);
