<?php

class CriaturaController
{
    private function getAll()
    {
        return $_SESSION['criaturas'] ?? [];
    }

    private function saveAll($criaturas)
    {
        $_SESSION['criaturas'] = $criaturas;
    }

    private function findById($id)
    {
        $criaturas = $this->getAll();
        return $criaturas[$id] ?? null;
    }

    public function index()
    {
        $criaturas = $this->getAll();
        $flashSonido = $_SESSION['flash_sonido'] ?? null;
        unset($_SESSION['flash_sonido']);
        include __DIR__ . '/../views/list.php';
    }

    public function create($errors = [], $old = [])
    {
        include __DIR__ . '/../views/form.php';
    }

    public function store()
    {
        $data = $this->sanitize($_POST);

        $errors = $this->validate($data);
        if (!empty($errors)) {
            return $this->create($errors, $data);
        }

        $criatura = $this->buildCreature($data);
        $criaturas = $this->getAll();
        $id = uniqid('criatura_', true);

        $criaturas[$id] = $this->toArray($criatura, $data['tipo']);
        $this->saveAll($criaturas);

        $_SESSION['flash_sonido'] = $criatura->hacerSonido();
        header('Location: index.php');
        exit;
    }

    public function edit($id, $errors = [], $old = [])
    {
        $criatura = $this->findById($id);
        if (!$criatura) {
            header('Location: index.php');
            exit;
        }
        include __DIR__ . '/../views/form.php';
    }

    public function update($id)
    {
        $criatura = $this->findById($id);
        if (!$criatura) {
            header('Location: index.php');
            exit;
        }

        $data = $this->sanitize($_POST);
        $data['tipo'] = $criatura['tipo'];
        $errors = $this->validate($data, true);

        if (!empty($errors)) {
            return $this->edit($id, $errors, $data);
        }

        $criatura['peligrosidad'] = $data['peligrosidad'];
        $criatura['salud'] = $data['salud'];

        $criaturas = $this->getAll();
        $criaturas[$id] = $criatura;
        $this->saveAll($criaturas);

        header('Location: index.php');
        exit;
    }

    public function delete($id)
    {
        $criaturas = $this->getAll();
        if (isset($criaturas[$id])) {
            unset($criaturas[$id]);
            $this->saveAll($criaturas);
        }
        header('Location: index.php');
        exit;
    }

    private function sanitize($input)
    {
        return [
            'nombre' => trim($input['nombre'] ?? ''),
            'especie' => trim($input['especie'] ?? ''),
            'peligrosidad' => (int)($input['peligrosidad'] ?? 0),
            'salud' => trim($input['salud'] ?? ''),
            'tipo' => trim($input['tipo'] ?? ''),
            'envergadura' => trim($input['envergadura'] ?? ''),
            'profundidad' => trim($input['profundidad'] ?? ''),
            'terreno' => trim($input['terreno'] ?? ''),
        ];
    }

    private function validate($data, $isUpdate = false)
    {
        $errors = [];

        if (!$isUpdate) {
            if ($data['nombre'] === '') $errors[] = 'El nombre es obligatorio.';
            if ($data['especie'] === '') $errors[] = 'La especie es obligatoria.';
            if ($data['tipo'] === '') $errors[] = 'El tipo de criatura es obligatorio.';
        }

        if ($data['peligrosidad'] < 1 || $data['peligrosidad'] > 10) {
            $errors[] = 'La peligrosidad debe estar entre 1 y 10.';
        }

        if ($data['salud'] === '') {
            $errors[] = 'El estado de salud es obligatorio.';
        }

        if (!$isUpdate) {
            if ($data['tipo'] === 'voladora' && $data['envergadura'] === '') {
                $errors[] = 'La envergadura es obligatoria para criaturas voladoras.';
            }
            if ($data['tipo'] === 'marina' && $data['profundidad'] === '') {
                $errors[] = 'La profundidad es obligatoria para criaturas marinas.';
            }
            if ($data['tipo'] === 'terrestre' && $data['terreno'] === '') {
                $errors[] = 'El tipo de terreno es obligatorio para criaturas terrestres.';
            }
        }

        return $errors;
    }

    private function buildCreature($data)
    {
        switch ($data['tipo']) {
            case 'voladora':
                return new Voladora($data['nombre'], $data['especie'], $data['peligrosidad'], $data['salud'], $data['envergadura']);
            case 'marina':
                return new Marina($data['nombre'], $data['especie'], $data['peligrosidad'], $data['salud'], $data['profundidad']);
            case 'terrestre':
            default:
                return new Terrestre($data['nombre'], $data['especie'], $data['peligrosidad'], $data['salud'], $data['terreno']);
        }
    }

    private function toArray($criatura, $tipo)
    {
        $base = [
            'tipo' => $tipo,
            'nombre' => $criatura->getNombre(),
            'especie' => $criatura->getEspecie(),
            'peligrosidad' => $criatura->getPeligrosidad(),
            'salud' => $criatura->getSalud(),
        ];

        if ($tipo === 'voladora') $base['envergadura'] = $criatura->getEnvergadura();
        if ($tipo === 'marina') $base['profundidad'] = $criatura->getProfundidad();
        if ($tipo === 'terrestre') $base['terreno'] = $criatura->getTerreno();

        return $base;
    }
}