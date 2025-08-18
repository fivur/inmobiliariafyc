// Barrios organizados por comunas de Armenia y otras ciudades del Quindío
const neighborhoods = {
    'Armenia': {
        'Comuna 1': [
            'Centro', 'La Fachada', 'Fundadores', 'Santander', 'Obrero', 'Villa del Prado',
            'Modelo', 'Brasilia', 'Galán', 'Centenario', 'Libertadores'
        ],
        'Comuna 2': [
            'Quimbaya', 'Ciudadela del Café', 'Bosques de Pinares', 'Pinares de San Martín',
            'Villa Liliana', 'Quintas de San Martín', 'San Martín', 'Villa Natalia'
        ],
        'Comuna 3': [
            'Laureles', 'La Castellana', 'Villa del Sur', 'Bosques del Sur', 'Portal del Quindío',
            'Quintas del Sur', 'Villa Carolina', 'Mirador del Sur'
        ],
        'Comuna 4': [
            'Alfonso López', 'Villa Amparo', 'El Caimo', 'Bello Horizonte', 'Villa Teresita',
            'La Patria', 'El Edén', 'Villa del Norte'
        ],
        'Comuna 5': [
            'Zuldemayda', 'Villa Pilar', 'El Guásimo', 'La Secreta', 'Villa del Río',
            'El Paraíso', 'La Esperanza', 'Villa Mercedes'
        ],
        'Comuna 6': [
            'Cafetero', 'El Poblado', 'Villa Marcela', 'Los Naranjos', 'Villa del Campo',
            'El Vergel', 'La Floresta', 'Villa Andrea'
        ],
        'Comuna 7': [
            'Maracaibo', 'Villa Alejandra', 'El Rocío', 'La Patria Nueva', 'Villa del Pinar',
            'El Mirador', 'La Colina', 'Villa Esperanza'
        ],
        'Comuna 8': [
            'Decamerón', 'Villa del Sol', 'El Portal', 'La Camelia', 'Villa del Lago',
            'El Jardín', 'La Pradera', 'Villa Hermosa'
        ]
    },
    'Calarcá': [
        'Centro', 'La Estación', 'El Bosque', 'Villa del Río', 'San José',
        'La Esperanza', 'El Paraíso', 'Villa Nueva', 'Los Fundadores'
    ],
    'Circasia': [
        'Centro', 'La Inmaculada', 'El Rosal', 'Villa del Campo', 'San Antonio',
        'La Palma', 'El Mirador', 'Villa Esperanza'
    ],
    'Córdoba': [
        'Centro', 'La Unión', 'El Progreso', 'Villa del Norte', 'San Rafael',
        'La Paz', 'El Porvenir'
    ],
    'Filandia': [
        'Centro', 'Colón', 'La Colina', 'Villa del Café', 'San Pedro',
        'El Mirador', 'La Esperanza'
    ],
    'Génova': [
        'Centro', 'La Floresta', 'El Jardín', 'Villa del Valle', 'San Miguel',
        'La Pradera'
    ],
    'La Tebaida': [
        'Centro', 'La Estación', 'El Bosque', 'Villa del Sur', 'San Juan',
        'La Esperanza', 'El Progreso'
    ],
    'Montenegro': [
        'Centro', 'La Aldea', 'El Paraíso', 'Villa del Río', 'San Carlos',
        'La Palma', 'El Mirador', 'Villa Nueva'
    ],
    'Pijao': [
        'Centro', 'La Colina', 'El Rosal', 'Villa del Campo', 'San Antonio'
    ],
    'Quimbaya': [
        'Centro', 'La Estación', 'El Bosque', 'Villa del Norte', 'San José',
        'La Esperanza', 'El Jardín'
    ],
    'Salento': [
        'Centro', 'El Mirador', 'La Colina', 'Villa del Valle', 'San Pedro',
        'La Esperanza'
    ],
    'Buenavista': [
        'Centro', 'La Palma', 'El Progreso', 'Villa del Sur', 'San Rafael'
    ]
};

function updateNeighborhoods() {
    const citySelect = document.querySelector('select[name="location"]');
    const neighborhoodSelect = document.querySelector('select[name="neighborhood"]');
    
    if (!citySelect || !neighborhoodSelect) return;
    
    const selectedCity = citySelect.value;
    
    // Limpiar opciones actuales
    neighborhoodSelect.innerHTML = '<option value="">Seleccionar barrio</option>';
    
    if (selectedCity && neighborhoods[selectedCity]) {
        const cityNeighborhoods = neighborhoods[selectedCity];
        
        if (Array.isArray(cityNeighborhoods)) {
            // Para ciudades con lista simple
            cityNeighborhoods.forEach(neighborhood => {
                const option = document.createElement('option');
                option.value = neighborhood;
                option.textContent = neighborhood;
                neighborhoodSelect.appendChild(option);
            });
        } else {
            // Para Armenia con comunas
            Object.keys(cityNeighborhoods).forEach(comuna => {
                const optgroup = document.createElement('optgroup');
                optgroup.label = comuna;
                
                cityNeighborhoods[comuna].forEach(neighborhood => {
                    const option = document.createElement('option');
                    option.value = neighborhood;
                    option.textContent = neighborhood;
                    optgroup.appendChild(option);
                });
                
                neighborhoodSelect.appendChild(optgroup);
            });
        }
    }
}

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    const citySelect = document.querySelector('select[name="location"]');
    if (citySelect) {
        citySelect.addEventListener('change', updateNeighborhoods);
        // Actualizar al cargar si ya hay una ciudad seleccionada
        updateNeighborhoods();
    }
});