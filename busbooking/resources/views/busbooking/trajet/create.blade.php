 @extends('busbooking.base')
 @section('title', "creation d'un trajet")
 @section('contenu')
     <form action="" method="POST">
         @csrf
         <input type="text" name="ville_depart" placeholder="ville de départ" required>

         <input type="text" name="ville_arrivée" placeholder="ville d'arrivée" required>

         <input type="date" name="date_depart" placeholder="date de depart" required>

         <input type="time" name="heure_depart" placeholder="heure de depart" required>

         <input type="number" name="prix" placeholder="prix" required>



         <button type="submit">RESERVER</button>

     </form>
