<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Page des patients</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

       
        <link rel="stylesheet" href="{{url('css/rdv.css')}}">
    </head>
    
        <header>
         <h2>Gestion des rendez_vous</h2>
            <nav>
              <ul>
                <li><a href="#">Accueil</a></li>
                <li><a href="#">Nos services</a></li>
                <li><a href="#">Prendre rendez-vous</a></li>
                <li><a href="#">Gestion des patients</a></li>
                <li><a href="#">Contactez-nous</a></li>
              </ul>
            </nav>
          </header>

            <div class="relative sm:flex sm:justify-center sm:items-center min-h-screen bg-dots-darker bg-center bg-gray-100 dark:bg-dots-lighter dark:bg-gray-900 selection:bg-red-500 selection:text-white">
                <div class="flex justify-center pt-8">


                <form action="{{route('rendez_vous.store')}}" method="post" class="form bg-white p-6 border-1">
                    <div>
                        <h1>prendre rendez-vous</h1>
                    </div>
                    @csrf



                    <div>
                        <label for="rendez-nom" class="text-sm label">Nom compte</label>
                        <input  id="rendez-nom"   name="rendez-nom" value="{{old('rendez-nom')}}" type="text" >

                        @error('rendez-nom')
                           <div class="form-error">

                          {{$message}}
                          </div>

                         @enderror
                    </div>
                    <div>
                        <label for="rendez_num">Numero-tele</label>
                        <input  id="rendez_num"   name="rendez_num" value="{{old('rendez_num')}}" type="text">
                        


                        @error('rendez_num')
                           <div class="form-error">

                          {{$message}}
                          </div>

                         @enderror
                    </div>
                    <div>
                        <label for="rendez-motif">motif de visite</label>
                        <textarea id="rendez-motif" name="rendez-motif" rows="4" cols="50" value="{{old('rendez-motif')}}" required></textarea>
                        


                        @error('rendez-motif')
                           <div class="form-error">

                          {{$message}}
                          </div>

                         @enderror
                    </div>
                    

                    <div>
                        <label for="rendez-date">Date souhaitée :</label>
                        <input  id="rendez-date" name="rendez-date" value="{{old('rendez-date')}}" type="date"   >

                        @error('rendez-date')
                           <div class="form-error">

                          {{$message}}
                          </div>

                         @enderror
                    </div>
                    <div >
                        <label for="rendez-heure">Heure souhaitée :</label>
                        <input  id="rendez-heure" name="rendez-heure" value="{{old('rendez-heure')}}" type="time"   >

                        @error('rendez-heure')
                           <div class="form-error">

                          {{$message}}
                          </div>

                         @enderror
                    </div>
                  <div  class="success">

                    {{session('success')}}

                  </div>
                    <div>
                        <button type="submit">Prendre rendez-vous</button>
                    </div>
                </form>

            </div>








        </div>
        <h3>Liste des rendez_vous :</h3>
      <table>
<!--<thead>
          <tr>
             <th>Nom </th>
            <th>numero tel</th>
            <th>motif</th>
            <th>Date_naissance</th>
            <th>heure</th>
           </tr> 
        </thead>-->
        
        @if(isset($rendez_vous) && count($rendez_vous)>0)

            @foreach ($rendez_vous as $rendez)
          <tr>
             <td>nom: {{$rendez['nom'] }}</td>
            <td>numero: {{$rendez['rendez_num']}}</td>
            <td>motif: {{$rendez['motif']}}</td>
            <td>date: {{$rendez['date']}}</td>
            <td>heure: {{$rendez['heure']}}</td>
      
            <td>
              <form class= "ghanou" action="{{route('rendez_vous.destroy', $rendez->id)}}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button class="delete-btn" type="submit" value="Supprimer">annuler</button>
                </form>

            </td>
            </tr>
            @endforeach
            @else
           <strong> La liste est vide</strong>
            @endif


          <!-- Autres patients ici -->
        
      </table>







    </div>
    <footer>
        <p>Cabinet médical </p>
      </footer>

</body>
</html>
