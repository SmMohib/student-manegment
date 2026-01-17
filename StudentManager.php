<?php

class StudentManager
{
    private string $file;

    public function __construct(string $filePath = __DIR__ . '/students.json')
    {
        $this->file = $filePath;

        if (!file_exists($this->file)) {
            file_put_contents($this->file, json_encode([], JSON_PRETTY_PRINT));
        }
    }

    private function read(): array
    {
        $json = file_get_contents($this->file);
        $data = json_decode($json, true);
        return is_array($data) ? $data : [];
    }

    private function write(array $students): void
    {
        file_put_contents($this->file, json_encode($students, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    public function getAllStudents(): array
    {
        return $this->read();
    }

    public function getStudentById($id): ?array
    {
        $students = $this->read();
        foreach ($students as $student) {
            if ((string)$student['id'] === (string)$id) {
                return $student;
            }
        }
        return null;
    }

    public function create($data): array
    {
        $students = $this->read();

        // Generate new unique ID (integer)
        $maxId = 0;
        foreach ($students as $s) {
            $sid = (int)($s['id'] ?? 0);
            if ($sid > $maxId) $maxId = $sid;
        }
        $newId = $maxId + 1;

        // Prevent duplicate IDs (just in case)
        foreach ($students as $s) {
            if ((string)$s['id'] === (string)$newId) {
                return ['ok' => false, 'error' => 'Duplicate ID detected. Try again.'];
            }
        }

        $newStudent = [
            'id' => $newId,
            'name' => trim((string)($data['name'] ?? '')),
            'email' => trim((string)($data['email'] ?? '')),
            'phone' => trim((string)($data['phone'] ?? '')),
            'status' => trim((string)($data['status'] ?? 'Active')),
        ];

        $students[] = $newStudent;
        $this->write($students);

        return ['ok' => true, 'student' => $newStudent];
    }

    public function update($id, $data): array
    {
        $students = $this->read();
        $found = false;

        foreach ($students as $i => $student) {
            if ((string)$student['id'] === (string)$id) {
                $students[$i]['name'] = trim((string)($data['name'] ?? $student['name']));
                $students[$i]['email'] = trim((string)($data['email'] ?? $student['email']));
                $students[$i]['phone'] = trim((string)($data['phone'] ?? $student['phone']));
                $students[$i]['status'] = trim((string)($data['status'] ?? $student['status']));
                $found = true;
                break;
            }
        }

        if (!$found) return ['ok' => false, 'error' => 'Student not found'];

        $this->write($students);
        return ['ok' => true];
    }

    public function delete($id): array
    {
        $students = $this->read();
        $before = count($students);

        $students = array_values(array_filter($students, function ($s) use ($id) {
            return (string)$s['id'] !== (string)$id;
        }));

        if (count($students) === $before) {
            return ['ok' => false, 'error' => 'Student not found'];
        }

        $this->write($students);
        return ['ok' => true];
    }
}
