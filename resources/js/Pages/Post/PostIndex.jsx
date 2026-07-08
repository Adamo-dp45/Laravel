import { InfiniteScroll } from '@inertiajs/react'
import { Post } from '../../components/Post'

/**
 * 
 * @param {object} posts 
 * @returns 
 */
export default function PostIndex({posts}) {

    return <>
        <div className="container">
            <InfiniteScroll data="posts" className="row">
                {posts.data.map(p => (
                    <Post
                        id={p.id}
                        title={p.title}
                        slug={p.slug}
                        key={p.id}
                    />
                ))}
            </InfiniteScroll>
        </div>
    </>
}