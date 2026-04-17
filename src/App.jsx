import userCard from "./composants/userCard";
function App() {
  const academyName = "LocalHostAcademy";
 const sessionType = "React Fundations";
  // rule 1 : One root element
  // Action : Wrap the content in a single root element (e.g. , a div)
  // try to return two divs without wrapping them in a parent div , and see                                                              
    return(
    <>
      <div>
        <h1>Local host academy js course</h1>
        <userCard
          name="Tsfack stela"
          email="tsafackstela@example.com"
          status="Active"
          role="teacher"
          avatar="https://randomuser.me/api/portraits/men/44.jpg"
        />
      </div>
    </>
  );
}
export default App;

// export default App;
// import navBar from "./compenents/navBar";
// import userCard from "./composants/userCard";
// function App () {
//   return
//   <>
//   <div>
//     <h1>Bonjour</h1>
//     <userCard/>
//   </div>
//   </>
// }
// export default App ;
// REPONSES AUX QUESTIONS
// 1- On utilise des composants en react pour creer des morceaux d'interface reutilisable
//  cela permet de  reer une application comme un assemblage de blocs independants
// cela permet d'eviyer de repeter le meme code plusieurs fois pour des elements similaires
//2-HTML est un langage de balisage classqiue et fixe tandis que JSX est dynamique et permet
// d'ecrire du javascript directement dans le code qui ressemble à du HTML
// 3-On separe les fichioers pour avoir une meilleure organisation et une structure plus propre
// cela permet de bien separer la logique de l'affichage
// cela rend le code plus facile à lire et à maintenir
