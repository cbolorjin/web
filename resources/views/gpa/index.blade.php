<!DOCTYPE html>
<html>
<head>
    <title>GPA System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">

<h3 class="text-center">GPA Calculator</h3>

<!-- ADD FORM -->
<form method="POST" action="/gpa" class="mb-4">
    @csrf

    <input type="text" name="name" placeholder="Subject" class="form-control mb-2" required>

    <select name="grade_letter" class="form-control mb-2">
        <option>A</option>
        <option>A-</option>
        <option>B+</option>
        <option>B</option>
        <option>B-</option>
        <option>C+</option>
        <option>C</option>
        <option>D</option>
        <option>F</option>
    </select>

    <input type="number" name="credit" placeholder="Credit" class="form-control mb-2" required>

    <button class="btn btn-primary">Add</button>
</form>

<!-- TABLE -->
<table class="table table-bordered text-center">
    <tr>
        <th>#</th>
        <th>Subject</th>
        <th>Grade</th>
        <th>Credit</th>
        <th>Action</th>
    </tr>

    @foreach($subjects as $i => $s)
    <tr>
        <td>{{ $i+1 }}</td>
        <td>{{ $s->name }}</td>
        <td>{{ $s->grade_letter }}</td>
        <td>{{ $s->credit }}</td>
        <td>
            <a href="/edit/{{ $s->id }}" class="btn btn-warning btn-sm">Edit</a>

            <a href="/delete/{{ $s->id }}"
               onclick="return confirm('Устгах уу?')"
               class="btn btn-danger btn-sm">
               Delete
            </a>
        </td>
    </tr>
    @endforeach
</table>

<h4>GPA: {{ number_format($gpa,2) }}</h4>

</body>
</html>