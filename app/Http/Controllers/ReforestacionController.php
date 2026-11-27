<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ReforestacionController extends Controller
{
    public function index(): View
    {
        $pestanas = [
            [
                'id' => 'resumen-contexto',
                'titulo' => '1-2. Resumen y Problema',
                'subtitulo' => 'CBTA 35 • Contexto y Planteamiento',
                'contenido' => 'Programa de reforestación para el CBTA 35 (formación agropecuaria) ante la contaminación por plásticos y residuos, pérdida de áreas verdes, degradación del suelo, uso poco eficiente del agua y falta de conciencia ambiental. Se estructura en 4 acciones (vivero escolar con especies nativas, jornadas de plantación, cuidado y seguimiento, y campaña contra plásticos de un solo uso) y 5 etapas (diagnóstico, investigación, planeación, ejecución y seguimiento).',
                'pregunta' => 'Pregunta de investigación: ¿De qué manera un programa de reforestación puede atender las problemáticas ambientales del CBTA 35 y fortalecer la conciencia ambiental de su comunidad?',
                'palabras_clave' => ['reforestación', 'CBTA 35', 'especies nativas', 'vivero escolar', 'conciencia ambiental'],
                'datos' => [
                    'Contaminación por plásticos y residuos: manejo inadecuado de desechos sólidos y plásticos de un solo uso.',
                    'Deforestación y degradación del suelo: urbanización que redujo áreas verdes y desgastó la capa fértil.',
                    'Uso poco eficiente del agua: sin cobertura vegetal el suelo pierde humedad más rápido y exige mayor riego.',
                    'Falta de conciencia ambiental: hábitos de tirar basura o descuidar áreas verdes por costumbre y falta de información.',
                ],
                'imagen' => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 'justificacion-objetivos',
                'titulo' => '3-4. Justificación y Objetivos',
                'subtitulo' => 'Impacto Integral y Metas del Proyecto',
                'contenido' => 'Objetivo general: Proponer un programa de reforestación para el CBTA 35 que ayude a recuperar áreas verdes, proteger el suelo, cuidar el agua y fomentar la conciencia ambiental, vinculando la formación agropecuaria con toda la comunidad escolar.',
                'pregunta' => null,
                'palabras_clave' => [],
                'datos' => [
                    'Suelo: raíces que sujetan la tierra, frenan la erosión y mejoran la fertilidad.',
                    'Agua: menor evaporación y mayor infiltración de lluvia, reduciendo el gasto de riego.',
                    'Áreas verdes y residuos: sombra, espacios agradables, limpieza y separación de basura en jornadas.',
                    'Objetivos específicos: identificar zonas, elegir especies nativas, producir en vivero escolar, plantar con la comunidad, dar seguimiento/supervivencia y reducir plásticos de un solo uso.',
                ],
                'imagen' => 'https://images.unsplash.com/photo-1511497584788-876760111969?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 'marco-investigativo-teorico',
                'titulo' => '5-6. Marco Investigativo y Teórico',
                'subtitulo' => 'Investigación Documental y Propositiva',
                'contenido' => 'Estudio documental y propositivo basado en observación directa del plantel, revisión documental y consulta a docentes agropecuarios. Según la FAO, la deforestación mundial bajó de 17,6 millones ha/año (1990-2000) a 10,9 millones ha/año (2015-2025), pero sigue siendo alta; el Decenio de las Naciones Unidas sobre la Restauración de los Ecosistemas (2021-2030, PNUMA y FAO) impulsa esta restauración.',
                'pregunta' => null,
                'palabras_clave' => [],
                'datos' => [
                    'Fuentes principales: FAO (Evaluación de los Recursos Forestales Mundiales 2025), CONAFOR (Manual de restauración forestal, 2023) y Decenio ONU (PNUMA y FAO).',
                    'Reforestación y Restauración: recuperar un ecosistema funcional y duradero ante causas naturales o humanas.',
                    'Especie nativa y Vivero: planta adaptada naturalmente a clima y suelo local; vivero para producir plántulas hasta su siembra.',
                    'Erosión e Infiltración: desgaste de capa fértil por agua/viento vs. entrada del agua de lluvia al suelo.',
                ],
                'imagen' => 'https://images.unsplash.com/photo-1502082553048-f009c37129b9?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 'metodologia-capitulos',
                'titulo' => '7-8. Metodología y Capítulos',
                'subtitulo' => '5 Etapas y 4 Capítulos de Acción',
                'contenido' => 'Se desarrolla en 5 etapas (Diagnóstico, Investigación, Planeación, Ejecución y Seguimiento) con recursos como semillas/plántulas nativas, bolsas o charolas, tierra y composta, herramientas (palas, picos, regaderas), protecciones y formatos de registro.',
                'pregunta' => null,
                'palabras_clave' => [],
                'datos' => [
                    'Cap. 1 — Vivero escolar: sombra parcial, agua cercana, sustrato con tierra y composta, siembra y registro por grupo.',
                    'Cap. 2 — Jornadas de plantación: al inicio de lluvias con estudiantes, docentes y personal; hoyos, siembra cuidadosa, riego, protección y separación de residuos.',
                    'Cap. 3 — Cuidado y seguimiento: formato con fecha, especie, ubicación, grupo responsable y estado (vivo, con problemas o muerto) para calcular supervivencia.',
                    'Cap. 4 — Campaña contra los plásticos: reducción de un solo uso, contenedores de separación, carteles y pláticas.',
                ],
                'imagen' => 'https://images.unsplash.com/photo-1466692476868-aef1dfb1e735?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 'resultados-cronograma',
                'titulo' => '9-10. Resultados y Cronograma',
                'subtitulo' => 'Indicadores Esperados y Plan de 6 Meses',
                'contenido' => 'Al ser una propuesta previa a su ejecución, define resultados esperados e indicadores verificables a lo largo de 6 meses (ajustando los meses para que la plantación coincida con el inicio de las lluvias).',
                'pregunta' => null,
                'palabras_clave' => [],
                'datos' => [
                    'Recuperación de áreas verdes → Número de árboles plantados.',
                    'Árboles establecidos → Porcentaje de supervivencia a los 3 y 6 meses.',
                    'Vivero funcionando → Plantas producidas por grupo.',
                    'Menos basura y mayor participación → Kilos de residuos separados por jornada y estudiantes/docentes por actividad.',
                ],
                'imagen' => 'https://images.unsplash.com/photo-1523348837708-15d4a09cfac2?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'id' => 'conclusiones-fuentes',
                'titulo' => '11-12. Conclusiones y Anexos',
                'subtitulo' => 'Cierre, Referencias y Anexos del Proyecto',
                'contenido' => 'La reforestación atiende múltiples problemáticas del CBTA 35 cuando se combina con planeación, especies nativas, cuidado posterior y participación estudiantil, consolidando una cultura de respeto ambiental.',
                'pregunta' => null,
                'palabras_clave' => [],
                'datos' => [
                    'Anexo 1: Formato de registro de árboles (fecha, especie, ubicación, grupo responsable, estado en cada revisión y observaciones).',
                    'Anexo 2: Croquis del plantel con zonas a reforestar y fotos del diagnóstico.',
                    'Anexo 3 y 4: Lista de especies nativas elegidas (CONAFOR y docentes) y fotografías de vivero, plantación y campaña.',
                    'Referencias: CONAFOR (2023), FAO (2025), PNUMA/FAO (2021) y Noticias ONU (octubre 2025).',
                ],
                'imagen' => 'https://images.unsplash.com/photo-1513836279014-a89f7a76ae86?auto=format&fit=crop&w=900&q=80',
            ],
        ];

        $problematicasAcciones = [
            ['problema' => 'Plásticos y residuos', 'accion' => 'Campaña y limpieza en las jornadas'],
            ['problema' => 'Suelo degradado y pérdida de áreas verdes', 'accion' => 'Vivero y plantación'],
            ['problema' => 'Uso ineficiente del agua', 'accion' => 'Cobertura vegetal'],
            ['problema' => 'Falta de conciencia ambiental', 'accion' => 'Participación de los estudiantes'],
        ];

        $resultadosIndicadores = [
            ['resultado' => 'Recuperación de áreas verdes', 'indicador' => 'Número de árboles plantados'],
            ['resultado' => 'Árboles establecidos', 'indicador' => 'Porcentaje de supervivencia a los 3 y 6 meses'],
            ['resultado' => 'Vivero funcionando', 'indicador' => 'Plantas producidas por grupo'],
            ['resultado' => 'Menos basura en el plantel', 'indicador' => 'Kilos de residuos separados por jornada'],
            ['resultado' => 'Mayor participación', 'indicador' => 'Estudiantes y docentes por actividad'],
        ];

        $cronograma = [
            ['actividad' => 'Diagnóstico del plantel', 'meses' => [true, false, false, false, false, false]],
            ['actividad' => 'Investigación y selección de especies', 'meses' => [true, true, false, false, false, false]],
            ['actividad' => 'Planeación y responsables', 'meses' => [false, true, false, false, false, false]],
            ['actividad' => 'Vivero escolar', 'meses' => [false, true, true, true, false, false]],
            ['actividad' => 'Campaña contra los plásticos', 'meses' => [false, false, true, true, true, false]],
            ['actividad' => 'Jornada de plantación', 'meses' => [false, false, false, false, true, false]],
            ['actividad' => 'Cuidado y seguimiento', 'meses' => [false, false, false, false, true, true]],
            ['actividad' => 'Evaluación y entrega', 'meses' => [false, false, false, false, false, true]],
        ];

        $referencias = [
            [
                'texto' => 'Comisión Nacional Forestal. (2023). Manual de restauración forestal (3.ª ed.). Gobierno de México.',
                'url' => 'https://www.gob.mx/cms/uploads/attachment/file/851270/Manual_de_restauraci_n_forestal_version_digital_compressed.pdf',
            ],
            [
                'texto' => 'Organización de las Naciones Unidas para la Alimentación y la Agricultura. (2025). Evaluación de los recursos forestales mundiales 2025. FAO.',
                'url' => 'https://www.fao.org/forestry/our-focus/assessment-monitoring/es',
            ],
            [
                'texto' => 'Programa de las Naciones Unidas para el Medio Ambiente y Organización de las Naciones Unidas para la Alimentación y la Agricultura. (2021). Recrea. Reimagina. Restaura: el Decenio de las Naciones Unidas sobre la Restauración de los Ecosistemas. PNUMA.',
                'url' => 'https://www.unep.org/es/noticias-y-reportajes/comunicado-de-prensa/recrea-reimagina-restaura-el-decenio-de-las-naciones',
            ],
            [
                'texto' => 'Naciones Unidas. (2025, octubre). La deforestación mundial se ralentiza, pero los bosques siguen bajo presión. Noticias ONU.',
                'url' => 'https://news.un.org/es/story/2025/10/1540606',
            ],
        ];

        $galeria = [
            [
                'url' => 'https://images.unsplash.com/photo-1523348837708-15d4a09cfac2?auto=format&fit=crop&w=600&q=80',
                'titulo' => 'Vivero Escolar y Especies Nativas',
                'descripcion' => 'Producción de planta nativa con sustrato de tierra y composta, sombra parcial y registro por grupo en el CBTA 35.',
            ],
            [
                'url' => 'https://images.unsplash.com/photo-1542601906990-b4d3fb778b09?auto=format&fit=crop&w=600&q=80',
                'titulo' => 'Jornadas de Plantación y Suelo',
                'descripcion' => 'Siembra al inicio de lluvias, protección de árboles jóvenes, mejora del suelo y separación de residuos.',
            ],
            [
                'url' => 'https://images.unsplash.com/photo-1502082553048-f009c37129b9?auto=format&fit=crop&w=600&q=80',
                'titulo' => 'Seguimiento y Conciencia Ambiental',
                'descripcion' => 'Monitoreo de supervivencia a 3 y 6 meses y campaña contra los plásticos de un solo uso con toda la comunidad.',
            ],
        ];

        return view('reforestacion.index', compact(
            'pestanas',
            'problematicasAcciones',
            'resultadosIndicadores',
            'cronograma',
            'referencias',
            'galeria'
        ));
    }
}