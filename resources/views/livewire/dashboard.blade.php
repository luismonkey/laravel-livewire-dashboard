<div class="p-6 space-y-6">
    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($stats as $stat)
            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold">{{ $stat['title'] }}</h3>
                <p class="text-2xl mt-2">{{ $stat['value'] }}</p>
            </div>
        @endforeach
    </div>

    <!-- Chart -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold mb-4">Usuarios por mes</h3>
        <canvas id="usersChart"></canvas>
    </div>

    <!-- Table -->
    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-lg font-semibold mb-4">Últimos usuarios</h3>
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="p-2 border">Nombre</th>
                    <th class="p-2 border">Email</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr>
                        <td class="p-2 border">{{ $user['name'] }}</td>
                        <td class="p-2 border">{{ $user['email'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('usersChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartData['labels']),
            datasets: [{
                label: 'Usuarios',
                data: @json($chartData['values']),
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.2)',
                fill: true,
                tension: 0.3
            }]
        }
    });
</script>
@endpush
