<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\WhatsAppMessage;

class WhatsAppMessageSeeder extends Seeder
{
    public function run(): void
    {
        $messages = [
            // Mensajes generales - Flujo principal
            [
                'key' => 'general_sale_properties',
                'page_type' => 'general',
                'button_text' => 'Buscar propiedades en venta',
                'message_text' => 'Hola, quiero buscar propiedades en venta. ¿Podrías ayudarme con información sobre tipo de propiedad, zona y rango de precio?',
                'icon' => '1️⃣',
                'order' => 1,
                'active' => true
            ],
            [
                'key' => 'general_rent_properties',
                'page_type' => 'general',
                'button_text' => 'Buscar propiedades en arriendo',
                'message_text' => 'Hola, busco propiedades en arriendo. Me gustaría conocer las opciones disponibles según mi presupuesto y ubicación preferida.',
                'icon' => '2️⃣',
                'order' => 2,
                'active' => true
            ],
            [
                'key' => 'general_valuation',
                'page_type' => 'general',
                'button_text' => 'Valorar mi propiedad',
                'message_text' => 'Hola, me gustaría obtener una valoración de mi propiedad. ¿Podrían programar una visita gratuita para evaluarla?',
                'icon' => '3️⃣',
                'order' => 3,
                'active' => true
            ],
            [
                'key' => 'general_advisor',
                'page_type' => 'general',
                'button_text' => 'Hablar con un asesor',
                'message_text' => 'Hola, me gustaría hablar con un asesor especializado de FyC Venta Directa para recibir atención personalizada.',
                'icon' => '4️⃣',
                'order' => 4,
                'active' => true
            ],
            [
                'key' => 'general_financing',
                'page_type' => 'general',
                'button_text' => '¿Tienen financiamiento?',
                'message_text' => 'Hola, ¿tienen financiamiento disponible? Me gustaría conocer las opciones de crédito hipotecario y requisitos.',
                'icon' => '🏦',
                'order' => 5,
                'active' => true
            ],
            [
                'key' => 'general_commission',
                'page_type' => 'general',
                'button_text' => '¿Cobran comisión?',
                'message_text' => 'Hola, ¿cuál es su comisión por venta o arriendo? ¿Tienen costos iniciales?',
                'icon' => '💰',
                'order' => 6,
                'active' => true
            ],

            // Mensajes para página de venta
            [
                'key' => 'sale_consult_properties',
                'page_type' => 'sale',
                'button_text' => 'Consultar estas propiedades',
                'message_text' => 'Hola, me interesan las propiedades en venta que vi en su página. ¿Podrían darme más información sobre precios, características y disponibilidad?',
                'icon' => '📞',
                'order' => 1,
                'active' => true
            ],
            [
                'key' => 'sale_schedule_visit',
                'page_type' => 'sale',
                'button_text' => 'Agendar visita',
                'message_text' => 'Hola, me gustaría agendar una visita para ver propiedades en venta. ¿Qué horarios tienen disponibles esta semana?',
                'icon' => '📅',
                'order' => 2,
                'active' => true
            ],
            [
                'key' => 'sale_financing_info',
                'page_type' => 'sale',
                'button_text' => 'Información de financiamiento',
                'message_text' => 'Hola, estoy interesado en comprar pero necesito financiamiento. ¿Podrían ayudarme con información sobre créditos hipotecarios?',
                'icon' => '🏦',
                'order' => 3,
                'active' => true
            ],

            // Mensajes para página de arriendo
            [
                'key' => 'rent_consult_properties',
                'page_type' => 'rent',
                'button_text' => 'Consultar arriendos disponibles',
                'message_text' => 'Hola, me interesan las propiedades en arriendo. ¿Podrían contarme sobre requisitos, depósitos y proceso de aplicación?',
                'icon' => '📞',
                'order' => 1,
                'active' => true
            ],
            [
                'key' => 'rent_schedule_visit',
                'page_type' => 'rent',
                'button_text' => 'Agendar visita',
                'message_text' => 'Hola, me gustaría agendar una visita para ver propiedades en arriendo. ¿Cuándo podríamos coordinar?',
                'icon' => '📅',
                'order' => 2,
                'active' => true
            ],
            [
                'key' => 'rent_requirements',
                'page_type' => 'rent',
                'button_text' => 'Requisitos para arrendar',
                'message_text' => 'Hola, ¿cuáles son los requisitos y documentos necesarios para arrendar una propiedad con ustedes?',
                'icon' => '📋',
                'order' => 3,
                'active' => true
            ],

            // Mensajes para detalle de propiedad
            [
                'key' => 'property_consult_this',
                'page_type' => 'property',
                'button_text' => 'Me interesa esta propiedad',
                'message_text' => 'Hola, me interesa mucho la propiedad: {property_title}. ¿Podrían darme más detalles sobre características, precio final y disponibilidad?',
                'icon' => '🏠',
                'order' => 1,
                'active' => true
            ],
            [
                'key' => 'property_schedule_visit',
                'page_type' => 'property',
                'button_text' => 'Agendar visita',
                'message_text' => 'Hola, me gustaría agendar una visita para conocer personalmente: {property_title}. ¿Qué días y horarios tienen disponibles?',
                'icon' => '📅',
                'order' => 2,
                'active' => true
            ],
            [
                'key' => 'property_negotiation',
                'page_type' => 'property',
                'button_text' => 'Negociar precio',
                'message_text' => 'Hola, estoy muy interesado en: {property_title}. ¿Hay posibilidad de negociar el precio o tienen planes de financiamiento?',
                'icon' => '💰',
                'order' => 3,
                'active' => true
            ],
            [
                'key' => 'property_legal_process',
                'page_type' => 'property',
                'button_text' => 'Proceso legal y trámites',
                'message_text' => 'Hola, sobre la propiedad: {property_title}, ¿podrían explicarme el proceso legal, trámites y documentación necesaria?',
                'icon' => '⚖️',
                'order' => 4,
                'active' => true
            ],

            // Mensajes para publicar propiedad
            [
                'key' => 'publish_valuation',
                'page_type' => 'publish',
                'button_text' => 'Valoración gratuita',
                'message_text' => 'Hola, quiero vender mi propiedad y me gustaría una valoración gratuita. ¿Podrían programar una visita para evaluarla?',
                'icon' => '🏠',
                'order' => 1,
                'active' => true
            ],
            [
                'key' => 'publish_process',
                'page_type' => 'publish',
                'button_text' => 'Proceso de venta',
                'message_text' => 'Hola, ¿podrían explicarme cómo es el proceso para vender mi propiedad con FyC Venta Directa? ¿Qué servicios incluyen?',
                'icon' => '📋',
                'order' => 2,
                'active' => true
            ],
            [
                'key' => 'publish_commissions',
                'page_type' => 'publish',
                'button_text' => 'Comisiones y costos',
                'message_text' => 'Hola, ¿cuál es su comisión por vender mi propiedad? ¿Tienen costos iniciales o solo cobran al concretar la venta?',
                'icon' => '💰',
                'order' => 3,
                'active' => true
            ],
            [
                'key' => 'publish_marketing',
                'page_type' => 'publish',
                'button_text' => 'Estrategia de marketing',
                'message_text' => 'Hola, ¿qué estrategias de marketing utilizan para vender propiedades? ¿En qué plataformas publican?',
                'icon' => '📱',
                'order' => 4,
                'active' => true
            ]
        ];

        foreach ($messages as $message) {
            WhatsAppMessage::create($message);
        }
    }
}