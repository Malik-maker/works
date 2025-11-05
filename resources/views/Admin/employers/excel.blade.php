<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Company Name</th>
            <th>Contact Person</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Industry</th>
            <th>Location</th>
            <th>Country</th>
            <th>Website</th>
            <th>Company Role</th>
            <th>Jobs Posted</th>
            <th>Registered On</th>
        </tr>
    </thead>
    <tbody>
        @foreach($employers as $index => $employer)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $employer->company_name }}</td>
            <td>{{ $employer->name }}</td>
            <td>{{ $employer->email }}</td>
            <td>{{ $employer->phone }}</td>
            <td>{{ $employer->industry }}</td>
            <td>{{ $employer->location }}</td>
            <td>{{ $employer->country }}</td>
            <td>{{ $employer->website ?? 'N/A' }}</td>
            <td>{{ $employer->company_role }}</td>
            <td>{{ $employer->posted_jobs_count }}</td>
            <td>{{ $employer->created_at->format('F d, Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
