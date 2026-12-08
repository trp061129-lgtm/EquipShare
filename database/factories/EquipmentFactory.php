<?php

namespace Database\Factories;

use App\Models\Equipment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Equipment>
 */
class EquipmentFactory extends Factory
{
    /**
     * Catálogo de equipamentos típicos da Universidade dos Açores
     * (campus de Ponta Delgada, Angra do Heroísmo e Horta).
     * Usado pelo EquipmentSeeder (cada item uma vez) e pela factory (item ao acaso).
     *
     * 'code' é o prefixo do número de série de cada categoria.
     */
    public const CATALOGUE = [
        // --- Audiovisual ---
        [
            'code' => 'AV',
            'category' => 'Audiovisual',
            'name' => 'Projetor portátil Full HD',
            'description' => 'Projetor de 3500 lúmens com resolução 1920×1080 e entradas HDMI e VGA. Inclui comando, cabo HDMI de 5 m e mala de transporte. Indicado para aulas, defesas de dissertação e apresentações em salas sem projetor fixo. Levantamento no Campus de Ponta Delgada.',
        ],
        [
            'code' => 'AV',
            'category' => 'Audiovisual',
            'name' => 'Projetor de curta distância',
            'description' => 'Projeta uma imagem de 2 m de largura a menos de 1 m da parede, sem sombras de quem apresenta. Inclui cabo HDMI e adaptador USB-C. Pensado para salas pequenas e trabalho de grupo. Levantamento no Campus de Angra do Heroísmo.',
        ],
        [
            'code' => 'AV',
            'category' => 'Audiovisual',
            'name' => 'Ecrã de projeção com tripé',
            'description' => 'Tela branca mate de 200×150 cm, montada num tripé de altura regulável. Monta-se em poucos minutos e arruma-se no estojo incluído. Para auditórios, átrios e sessões fora das salas de aula. Levantamento no Campus de Ponta Delgada.',
        ],
        [
            'code' => 'AV',
            'category' => 'Audiovisual',
            'name' => 'Kit de videoconferência',
            'description' => 'Câmara motorizada com zoom ótico, microfone de mesa com alcance de sala e coluna, tudo ligado ao portátil por um único cabo USB. Permite aulas e reuniões híbridas entre os campus de Ponta Delgada, Angra do Heroísmo e Horta. Levantamento no Campus de Ponta Delgada.',
        ],
        [
            'code' => 'AV',
            'category' => 'Audiovisual',
            'name' => 'Apresentador sem fios com ponteiro laser',
            'description' => 'Comando para avançar e recuar diapositivos a até 20 m, com ponteiro laser vermelho. Funciona com recetor USB, sem instalar programas. Devolver com as pilhas incluídas. Levantamento no Campus da Horta.',
        ],

        // --- Informática ---
        [
            'code' => 'INF',
            'category' => 'Informática',
            'name' => 'Portátil 14" para uso académico',
            'description' => 'Processador Intel Core i5, 16 GB de memória e disco SSD de 512 GB, com Windows 11 e o pacote Office. Inclui carregador e bolsa. Para quem precisa de computador em aulas práticas, exames informatizados ou trabalho fora de casa. Os dados pessoais são apagados na devolução. Levantamento no Campus de Ponta Delgada.',
        ],
        [
            'code' => 'INF',
            'category' => 'Informática',
            'name' => 'Portátil 15" para programação',
            'description' => 'Processador de 8 núcleos, 32 GB de memória e SSD de 1 TB, com Ubuntu e ferramentas de desenvolvimento já instaladas (VS Code, Git, Docker, PHP e Python). Indicado para projetos das unidades curriculares de informática e engenharia. Levantamento no Campus de Ponta Delgada.',
        ],
        [
            'code' => 'INF',
            'category' => 'Informática',
            'name' => 'Tablet 11" com caneta',
            'description' => 'Ecrã de 11 polegadas, 128 GB e caneta digital, com capa-teclado. Útil para anotar materiais, desenhar esquemas e recolher dados em formulários no terreno. Levantamento no Campus de Angra do Heroísmo.',
        ],
        [
            'code' => 'INF',
            'category' => 'Informática',
            'name' => 'Kit Raspberry Pi 5',
            'description' => 'Raspberry Pi 5 com 8 GB, cartão microSD de 64 GB com o sistema instalado, fonte de alimentação, caixa com ventoinha e cabo micro-HDMI. Para aulas de sistemas embebidos, redes e Internet das Coisas. Levantamento no Campus de Ponta Delgada.',
        ],
        [
            'code' => 'INF',
            'category' => 'Informática',
            'name' => 'Kit Arduino com sensores',
            'description' => 'Placa Arduino Uno, placa de ensaio, cabos e um conjunto de sensores (temperatura, humidade, luz, distância e movimento), com motores e LEDs. Arrumado em caixa com divisórias e lista de componentes, que é conferida na devolução. Levantamento no Campus de Ponta Delgada.',
        ],
        [
            'code' => 'INF',
            'category' => 'Informática',
            'name' => 'Disco SSD externo 1 TB',
            'description' => 'Disco portátil USB-C de 1 TB, resistente a quedas. Para transportar dados de investigação, cópias de segurança e gravações de vídeo. O conteúdo é apagado na devolução. Levantamento no Campus da Horta.',
        ],

        // --- Fotografia e vídeo ---
        [
            'code' => 'FV',
            'category' => 'Fotografia e vídeo',
            'name' => 'Câmara mirrorless com objetiva 24-105 mm',
            'description' => 'Câmara de sensor full frame com objetiva zoom 24-105 mm, duas baterias, carregador e cartão de 128 GB. Grava vídeo 4K. Para reportagem, documentação de eventos e trabalhos de comunicação. Levantamento no Campus de Ponta Delgada.',
        ],
        [
            'code' => 'FV',
            'category' => 'Fotografia e vídeo',
            'name' => 'Câmara de vídeo 4K',
            'description' => 'Câmara de mão com zoom ótico de 20×, estabilização e entrada para microfone externo. Inclui bateria de longa duração e saco. Indicada para gravar aulas, entrevistas e conferências. Levantamento no Campus de Angra do Heroísmo.',
        ],
        [
            'code' => 'FV',
            'category' => 'Fotografia e vídeo',
            'name' => 'Tripé de vídeo com cabeça fluida',
            'description' => 'Tripé de alumínio até 1,7 m, com cabeça fluida para movimentos suaves e prato de engate rápido. Suporta até 6 kg. Levantamento no Campus de Ponta Delgada.',
        ],
        [
            'code' => 'FV',
            'category' => 'Fotografia e vídeo',
            'name' => 'Kit de iluminação LED',
            'description' => 'Três painéis LED de cor regulável, com suportes, difusores e mala de transporte. Para gravações em estúdio improvisado, entrevistas e fotografia de produto. Levantamento no Campus de Ponta Delgada.',
        ],
        [
            'code' => 'FV',
            'category' => 'Fotografia e vídeo',
            'name' => 'Drone com câmara 4K',
            'description' => 'Drone de 249 g com câmara 4K estabilizada, três baterias e comando com ecrã. Usado em levantamentos de costa, cartografia e registo de eventos. Só é emprestado a utilizadores com formação de piloto e o voo segue as regras da ANAC. Levantamento no Campus da Horta.',
        ],

        // --- Som ---
        [
            'code' => 'SOM',
            'category' => 'Som',
            'name' => 'Gravador de áudio portátil',
            'description' => 'Gravador estéreo com microfones incorporados, entradas para microfones externos e cartão de 32 GB. Ideal para entrevistas, recolha de testemunhos e gravação de aulas. Levantamento no Campus de Ponta Delgada.',
        ],
        [
            'code' => 'SOM',
            'category' => 'Som',
            'name' => 'Microfones de lapela sem fios',
            'description' => 'Dois emissores de lapela e um recetor que se liga à câmara, ao telemóvel ou ao portátil, com alcance até 100 m. Inclui estojo de carga. Para vídeo, podcasts e conferências. Levantamento no Campus de Angra do Heroísmo.',
        ],
        [
            'code' => 'SOM',
            'category' => 'Som',
            'name' => 'Coluna amplificada com microfone',
            'description' => 'Coluna portátil com bateria, entrada Bluetooth e microfone de mão sem fios. Chega para uma sala de 100 pessoas ou uma visita de estudo ao ar livre. Levantamento no Campus de Ponta Delgada.',
        ],

        // --- Laboratório ---
        [
            'code' => 'LAB',
            'category' => 'Laboratório',
            'name' => 'Microscópio ótico binocular',
            'description' => 'Microscópio com objetivas de 4×, 10×, 40× e 100× (imersão), iluminação LED e platina mecânica. Inclui capa e óleo de imersão. Para aulas práticas de biologia e trabalhos de investigação. Uso nos laboratórios da universidade. Levantamento no Campus de Ponta Delgada.',
        ],
        [
            'code' => 'LAB',
            'category' => 'Laboratório',
            'name' => 'Medidor multiparâmetro de bancada',
            'description' => 'Mede pH, condutividade e temperatura, com elétrodos, soluções de calibração e suporte. Para análises de solos e águas em aulas de química e ciências agrárias. Calibrar antes de cada utilização. Levantamento no Campus de Angra do Heroísmo.',
        ],
        [
            'code' => 'LAB',
            'category' => 'Laboratório',
            'name' => 'Balança de precisão portátil',
            'description' => 'Balança de 0,01 g de resolução até 500 g, com pesos de calibração e funcionamento a pilhas. Para pesagem de amostras no laboratório e no campo. Levantamento no Campus de Angra do Heroísmo.',
        ],

        // --- Trabalho de campo ---
        [
            'code' => 'CMP',
            'category' => 'Trabalho de campo',
            'name' => 'Recetor GPS de mão',
            'description' => 'GPS resistente à água, com mapas topográficos e registo de percursos e pontos. Funciona com pilhas AA. Para cartografia, geologia e monitorização de espécies nas ilhas. Levantamento no Campus de Ponta Delgada.',
        ],
        [
            'code' => 'CMP',
            'category' => 'Trabalho de campo',
            'name' => 'Sonda multiparamétrica de qualidade da água',
            'description' => 'Sonda submersível que mede temperatura, salinidade, oxigénio dissolvido e pH, com cabo de 10 m e registo de dados. Para trabalhos de oceanografia, lagoas e ribeiras. Lavar com água doce depois de cada utilização no mar. Levantamento no Campus da Horta.',
        ],
        [
            'code' => 'CMP',
            'category' => 'Trabalho de campo',
            'name' => 'Estação meteorológica portátil',
            'description' => 'Mede temperatura, humidade, vento, chuva e radiação solar, com registo automático e tripé. Usada em ensaios agrícolas e estudos de clima nas pastagens. Levantamento no Campus de Angra do Heroísmo.',
        ],
        [
            'code' => 'CMP',
            'category' => 'Trabalho de campo',
            'name' => 'Binóculos 10×42',
            'description' => 'Binóculos estanques com ampliação de 10× e alça de pescoço. Para observação de aves marinhas e cetáceos em saídas de campo e cruzeiros científicos. Levantamento no Campus da Horta.',
        ],
        [
            'code' => 'CMP',
            'category' => 'Trabalho de campo',
            'name' => 'Câmara de armadilhagem fotográfica',
            'description' => 'Câmara com sensor de movimento e visão noturna por infravermelhos, para fixar em árvores ou estacas. Regista fotografia e vídeo durante semanas com o mesmo conjunto de pilhas. Usada na monitorização de fauna. Levantamento no Campus de Ponta Delgada.',
        ],
    ];

    /**
     * Um equipamento do catálogo, ao acaso, com um número de série novo.
     */
    public function definition(): array
    {
        $item = fake()->randomElement(self::CATALOGUE);

        return [
            'name' => $item['name'],
            'description' => $item['description'],
            // 4 algarismos: não colide com os números de 3 algarismos do EquipmentSeeder
            'serial_number' => fake()->unique()->numerify('UAC-' . $item['code'] . '-####'),
            'category' => $item['category'],
            'status' => 'available',
            'image' => null,
        ];
    }
}
