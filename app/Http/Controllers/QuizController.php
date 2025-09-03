<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function showQuestion1()
    {
        return view('quiz/quiz');
    }

    public function submitQuestion1(Request $request)
    {
        $request->validate(['p1' => 'required']);
        session(['p1' => $request->input('p1')]);

        return redirect()->route('pergunta2');
    }

    public function showQuestion2()
    {
        return view('quiz/pgt2');
    }

    public function submitQuestion2(Request $request)
    {
        $request->validate(['p2' => 'required']);
        session(['p2' => $request->input('p2')]);

        return redirect()->route('pergunta3');
    }

    public function showQuestion3()
    {
        return view('quiz/pgt3');
    }

    public function submitQuestion3(Request $request)
    {
        $request->validate(['p3' => 'required']);
        session(['p3' => $request->input('p3')]);

        return redirect()->route('pergunta4');
    }

    public function showQuestion4()
    {
        return view('quiz/pgt4');
    }

    public function submitQuestion4(Request $request)
    {
        $request->validate(['p4' => 'required']);
        session(['p4' => $request->input('p4')]);

        return redirect()->route('pergunta5');
    }

    public function showQuestion5()
    {
        return view('quiz/pgt5');
    }

    public function submitQuestion5(Request $request)
    {
        $request->validate(['p5' => 'required']);
        session(['p5' => $request->input('p5')]);

        return redirect()->route('quiz.result');
    }

    public function showResult(){
        
        $answers = session()->only(['p1', 'p2', 'p3', 'p4', 'p5']);
        $recommendations = $this->getRecommendation($answers);

        $descriptions = [
            'Pílula anticoncepcional' => 'Pequeno comprimido contendo um hormônio ou uma pílula combinada contendo dois hormônios, que precisa ser tomado por você todos os dias no mesmo horário. Ele é comprado com receita médica.',
            'Adesivo contraceptivo' => 'Pequeno quadrado de plástico da cor da pele que adere à sua pele e libera hormônios. Pode ser colocado por você mesma uma vez por semana e é comprado com receita médica.',
            'Implante Contraceptivo' => 'Pequeno bastão flexível de silicone que libera hormônios por até três anos. É colocado no seu braço, por baixo da sua pele, por um médico e é comprado com a apresentação da receita médica.',
            'DIU hormonal' => 'O DIU hormonal é uma pequena estrutura plástica macia, em forma de T, que libera baixos níveis do hormônio progestina por cinco anos. Ele é colocado no seu útero por um médico e é custeado pelos planos de saúde.',
            'Preservativo masculino' => 'Um envoltório fino que é colocado recobrindo o pênis ereto para impedir que os espermatozoides cheguem na vagina; é também o método que ajuda a diminuir o risco de contrair infecções sexualmente transmissíveis (ISTs).',
            'Preservativo feminino' => 'Preservativo interno que funciona da mesma forma que o preservativo masculino, mas que é colocado na vagina.',
            'Diafragma' => 'Um copo de silicone colocado na vagina que impede que os espermatozoides cheguem até o útero.',
            'DIU de cobre' => 'O DIU de cobre é uma pequena estrutura plástica em forma de T que contém um fio de cobre. Ele é colocado no seu útero por um médico e evita a gravidez por até dez anos.',
            'Anel vaginal' => 'Pequeno anel flexível que é colocado por você mesma na vagina com apresentação da receita médica e libera hormônios por três semanas.',
            'Injeção anticoncepcional' => 'Injeção contendo hormônio(s) que é aplicada uma vez a cada um ou três meses e é comprado com receita médica.',
            'Esponja' => 'Pequeno pedaço de espuma arredondado com uma alça de náilon que é colocado na vagina logo antes da relação sexual.'
        ];

        $images = [
            'Pílula anticoncepcional' => 'images/methods/pilula_anticoncepcional.png',
            'Adesivo contraceptivo' => 'images/methods/adesivo_contraceptivo.png',
            'Implante Contraceptivo' => 'images/methods/implante_contraceptivo.png',
            'DIU hormonal' => 'images/methods/diu_hormonal.png',
            'Preservativo masculino' => 'images/methods/preservativo_masculino.png',
            'Preservativo feminino' => 'images/methods/preservativo_feminino.png',
            'Diafragma' => 'images/methods/diafragma.png',
            'DIU de cobre' => 'images/methods/diu_de_cobre.png',
            'Anel vaginal' => 'images/methods/anel_vaginal.png',
            'Injeção anticoncepcional' => 'images/methods/injecao_anticoncepcional.png',
            'Esponja' => 'images/methods/esponja.png'
        ];

        return view('quiz/ranking', compact('recommendations', 'descriptions', 'images'));
    }


    private function getRecommendation($answers)
    {
        $methods = [];

        // Pergunta 1: Estilo de vida
        if ($answers['p1'] == 'Organizada') {
            $methods[] = "Pílula anticoncepcional";
            $methods[] = "Adesivo contraceptivo";
            $methods[] = "Injeção anticoncepcional";
        } elseif ($answers['p1'] == 'Espontânea') {
            $methods[] = "Implante contraceptivo";
            $methods[] = "DIU hormonal";
            $methods[] = "Esponja";
        }

        // Pergunta 2: Planejamento familiar
        if ($answers['p2'] == 'Nos próximos 12 meses') {
            $methods[] = "Preservativo masculino";
            $methods[] = "Preservativo feminino";
            $methods[] = "Diafragma";
            $methods[] = "Esponja";
        } elseif ($answers['p2'] == 'Em dois anos') {
            $methods[] = "Pílula anticoncepcional";
            $methods[] = "Adesivo contraceptivo";
            $methods[] = "Injeção anticoncepcional";
        } elseif ($answers['p2'] == 'Nem penso sobre isso agora') {
            $methods[] = "DIU de cobre";
            $methods[] = "Implante contraceptivo";
        }

        // Pergunta 3: Eficácia
        if ($answers['p3'] == 'Seria tranquilo') {
            $methods[] = "Preservativo masculino";
            $methods[] = "Preservativo feminino";
            $methods[] = "Esponja";
        } elseif ($answers['p3'] == 'Seria um desafio') {
            $methods[] = "DIU hormonal";
            $methods[] = "Implante contraceptivo";
        }

        // Pergunta 4: Preferência sobre hormônios
        if ($answers['p4'] == 'Funcionam para você') {
            $methods[] = "Pílula anticoncepcional";
            $methods[] = "Adesivo contraceptivo";
            $methods[] = "Injeção anticoncepcional";
        } elseif ($answers['p4'] == 'Você quer evitar') {
            $methods[] = "DIU de cobre";
            $methods[] = "Preservativo masculino";
            $methods[] = "Esponja";
        }

        // Pergunta 5: Menstruação
        if ($answers['p5'] == 'Mais curta e mais leve') {
            $methods[] = "Implante contraceptivo";
            $methods[] = "DIU hormonal";
            $methods[] = "Injeção anticoncepcional";
        } elseif ($answers['p5'] == 'Regular e previsível') {
            $methods[] = "Pílula anticoncepcional";
            $methods[] = "Adesivo contraceptivo";
        } elseif ($answers['p5'] == 'Desaparecer completamente') {
            $methods[] = "Implante contraceptivo";
            $methods[] = "DIU hormonal";
        } elseif ($answers['p5'] == 'Continuar sem alteração') {
            $methods[] = "DIU de cobre";
            $methods[] = "Preservativo masculino";
        }

        // Remover duplicatas e limitar a 5 métodos
        $methods = array_slice(array_unique($methods), 0, 5);

        // Verificação final
        if (empty($methods)) {
            $methods = ["Preservativo masculino", "Preservativo feminino"];
        }

        return $methods;
    }
}
