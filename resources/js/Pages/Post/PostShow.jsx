import { useForm } from "@inertiajs/react"
import { useState } from "react"

export default function PostShow({post, flash}) {
    const [showForm, setShowForm] = useState(false)
    const toggleForm = () => {
        setShowForm(true)
    }

    const {data, setData, post: p, processing, errors} = useForm({
        name: 'Damo',
        message: 'Merc'
    }) /* 'useForm' un hook qui permet de gérer les formulaires et peut prendre ne param des données initiales
        - 'data' les données
        - 'setData' le setter pour modifier une donnée
        - 'post' permet de déclancher la soumission du formulaire
        - 'processing' permet de savoir si le formulaire est en train d'être soumis
        - 'errors' va contenir les erreurs de validation
    */
    const handleSubmit = (e) => {
        e.preventDefault()
        p(`/inertia/blog/${post.id}/contact`)
    } /*
        - Par défaut quand on soumet en cas d'erreur il va me redirigé en m'envoyant une propriété 'errors'
    */
    console.log(errors)

    return <>
        <div className="container p-4">
            <p className="alert alert-success">{flash.success}</p>

            <h1>{post.title}</h1> #{post.id}
            <p>{post.slug}</p>

            {!showForm && <button className="mb-2 btn btn-secondary" onClick={toggleForm}>Intérèssé par l'article !</button>}
            {showForm && <form onSubmit={handleSubmit}>
                <div className="form-group mb-3">
                    <label className="form-label" htmlFor="n">Nom</label>
                    <input 
                        type="text"
                        name="name"
                        id="n"
                        className="form-control"

                        value={data.name}
                        onChange={e => setData('name', e.target.value)}
                    />
                </div>
                <div className="form-group mb-3">
                    <label className="form-label" htmlFor="m">Message</label>
                    <textarea 
                        name="message"
                        id="m"
                        className="form-control"
                        defaultValue={data.message}

                        onChange={e => setData('message', e.target.value)}
                    ></textarea>
                </div>
                <button 
                    className="btn btn-primary"
                    disabled={processing}
                >Envoyer</button>
            </form>}
        </div>
    </>
}