<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CatalogController extends Controller
{
    // Временный массив: в ЛПР №19 его заменит база данных.
    private function pupils(): array
    {
        return [
            ['id' => 1, 'code' => 'PUP-001', 'full_name' => 'Алиев Тимур', 'birth_date' => '2010-03-14', 'email' => 'timur.aliev@example.com', 'average_score' => 4.6, 'has_benefit' => false, 'school_class' => '9А'],
            ['id' => 2, 'code' => 'PUP-002', 'full_name' => 'Иванова Алина', 'birth_date' => '2010-07-22', 'email' => 'alina.ivanova@example.com', 'average_score' => 4.9, 'has_benefit' => true, 'school_class' => '9А'],
            ['id' => 3, 'code' => 'PUP-003', 'full_name' => 'Сериков Данияр', 'birth_date' => '2010-11-05', 'email' => 'daniyar.serikov@example.com', 'average_score' => 4.1, 'has_benefit' => false, 'school_class' => '9Б'],
            ['id' => 4, 'code' => 'PUP-004', 'full_name' => 'Ким София', 'birth_date' => '2010-01-19', 'email' => 'sofia.kim@example.com', 'average_score' => 4.8, 'has_benefit' => false, 'school_class' => '9Б'],
            ['id' => 5, 'code' => 'PUP-005', 'full_name' => 'Нуртаев Арман', 'birth_date' => '2009-05-30', 'email' => 'arman.nurtaev@example.com', 'average_score' => 3.9, 'has_benefit' => true, 'school_class' => '10А'],
            ['id' => 6, 'code' => 'PUP-006', 'full_name' => 'Петрова Мария', 'birth_date' => '2009-09-12', 'email' => 'maria.petrova@example.com', 'average_score' => 4.7, 'has_benefit' => false, 'school_class' => '10А'],
            ['id' => 7, 'code' => 'PUP-007', 'full_name' => 'Ахметов Ерасыл', 'birth_date' => '2009-12-03', 'email' => 'yerassyl.akhmetov@example.com', 'average_score' => 4.3, 'has_benefit' => false, 'school_class' => '10Б'],
        ];
    }

    // GET /catalog?q=...&sort=...
    public function index(Request $request)
    {
        $pupils = collect($this->pupils());
        $search = $request->query('q');

        if ($search) {
            $pupils = $pupils->filter(
                fn ($pupil) => mb_stripos($pupil['full_name'], $search) !== false
            );
        }

        $sort = $request->query('sort', 'full_name');
        if (in_array($sort, ['full_name', 'birth_date', 'average_score'], true)) {
            $pupils = $pupils->sortBy($sort);
        }

        return view('catalog.index', [
            'title' => 'Список учеников',
            'pupils' => $pupils,
            'search' => $search,
            'sort' => $sort,
        ]);
    }

    // GET /catalog/3
    public function show(int $id)
    {
        $pupil = collect($this->pupils())->firstWhere('id', $id);
        abort_if(! $pupil, 404);

        return view('catalog.show', ['title' => $pupil['full_name'], 'pupil' => $pupil]);
    }

    // GET /catalog/code/PUP-001
    public function byCode(string $code)
    {
        $pupil = collect($this->pupils())->firstWhere('code', $code);
        abort_if(! $pupil, 404);

        return view('catalog.show', ['title' => $pupil['full_name'], 'pupil' => $pupil]);
    }

    // GET /catalog/class/9А или /catalog/class
    public function byClass(?string $schoolClass = null)
    {
        $pupils = collect($this->pupils());

        if ($schoolClass) {
            $pupils = $pupils->where('school_class', $schoolClass);
        }

        return view('catalog.index', [
            'title' => $schoolClass ? "Ученики класса {$schoolClass}" : 'Все классы',
            'pupils' => $pupils,
            'search' => null,
            'sort' => 'full_name',
        ]);
    }
}
