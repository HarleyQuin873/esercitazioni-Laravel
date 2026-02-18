 import { useState, useEffect} from 'react'
//  import reactLogo from './assets/react.svg'
//  import viteLogo from '/vite.svg'
import axios from 'axios' 
import { BrowserRouter as Router, Route, Routes, Link, useParams} from 'react-router-dom'
 import './App.css'

//  const PostList = ()=>{
//      const [ posts, setPosts ] = useState([]);

//      useEffect( () => {
//          axios.get('http://127.0.0.1:8000/api/posts')
//          .then(response =>{
//             setPosts(response.data)
//          })
//          .catch(error => {
//              console.error("Errore nel recupero dei post: ", error);
//          });
//      }, []);

//      return(
//       <div>
//         <h1>Lista dei post</h1>
//         <ul>
//           {
//             posts.map(post => {
//               <li key={post.id}>
//                 <Link to={`/posts/${post.id}`}>{post.title}</Link>
//               </li>

              
//             })
//           }
//         </ul>
//       </div>
//      );
//  }

 const PostList = () => {
  const [posts, setPosts] = useState([]);

  useEffect(() => {
    axios.get('http://127.0.0.1:8000/api/posts')
      .then(response => {
        setPosts(response.data);
      })
      .catch(error => {
        console.error("Errore nel recupero dei post: ", error);
      });
  }, []);

  return (
    <div>
      <h1>Lista dei post</h1>
      <ul>
        {posts.map(post => (
          <li key={post.id}>
            <Link to={`/posts/${post.id}`}>{post.title}</Link>
          </li>
        ))}
      </ul>
    </div>
  );
}


 const PostDetail = () =>{
    const {id} = useParams()
    const [post, setPost] = useState(null)

    useEffect( () => {
         axios.get(`http://127.0.0.1:8000/api/posts/${id}`)
         .then(response =>{
            setPost(response.data)
         })
         .catch(error => {
             console.error("Errore nel recupero del post: ", error);
         });
     }, [id]);

     if(!post){
        return <div> Non trovato</div>
     }

     return(
        <div>
            <h1>{post.title}</h1>
            <p>{post.content}</p>
        </div>
     )

 }

function App() {
  // const [count, setCount] = useState(0)
  //  console.log("✅ App montato con count =", count)
  return (
    // <>
    //   <div>
    //     <a href="https://vite.dev" target="_blank">
    //       <img src={viteLogo} className="logo" alt="Vite logo" />
    //     </a>
    //     <a href="https://react.dev" target="_blank">
    //       <img src={reactLogo} className="logo react" alt="React logo" />
    //     </a>
    //   </div>
    //   <h1>Vite + React</h1>
    //   <div className="card">
    //     <button onClick={() => setCount((count) => count + 1)}>
    //       count is {count}
    //     </button>
    //     <p>
    //       Edit <code>src/App.jsx</code> and save to test HMR
    //     </p>
    //   </div>
    //   <p className="read-the-docs">
    //     Click on the Vite and React logos to learn more
    //   </p>
    // </>
    
    <Router>
         <Routes>
             <Route path='/' element={<PostList/>} />
             <Route path='/posts/:id' element={<PostDetail />} />
         </Routes>
    </Router>


  )
}

export default App








// import { useState } from 'react'

// function App() {
//   const [count, setCount] = useState(0)

//   console.log("✅ React è montato!")

//   return (
//     <div style={{ padding: '2rem', fontSize: '1.5rem' }}>
//       <p>Conteggio: {count}</p>
//       <button onClick={() => setCount(count + 1)}>Aumenta</button>
//     </div>
//   )
// }

// export default App

