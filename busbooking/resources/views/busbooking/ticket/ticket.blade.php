 @extends('busbooking.base')
 @section('title', 'ticket de reservation')
 @section('contenu')
     <h2>Ticket de reservation</h2>
     <p>Nom: {{ $reservation->user->name }} </p>
     <p>Depart: {{ $reservation->trajets->depart }} </p>
     <p>Arrivée : {{ $reservation->trajets->date }} </p>
     <p>Date: {{ $reservation->trajets->prix }}FCFA </p>
     <button onclick="'window.print()">Imprimer le ticket</button>
