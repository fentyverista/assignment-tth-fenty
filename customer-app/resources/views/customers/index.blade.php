<x-layouts.app>
    <x-slot name="title">Customer TTH</x-slot>

    <table>
        <thead>
            <tr>
                <th>Customer ID</th>
                <th>Name</th>
                <th>Address</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($customers as $customer)
            <tr>
                <td>{{ $customer->CustID}}</td>
                <td>{{ $customer->Name}}</td>
                <td>{{ $customer->Address}}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
  
</x-layouts.app>
