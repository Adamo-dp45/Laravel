import { Layout } from '../Layout'

export default function Demo() {
    return <>
        <div className="container">
            <h1>Demo</h1>
        </div>
    </>
}

Demo.layout = (page) => <Layout children={page}></Layout>