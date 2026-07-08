import { Link } from '@inertiajs/react'
import { FormattedNumber } from './FormattedNumber'

export function Post({
    id,
    title,
    slug
}) {
    const n = 1500

    return (
        <div className="col-md-4">
            <div className="card mb-3">
                <div className="card-body">
                    <div className="card-title">
                        <Link
                            href={`/inertia/blog/${id}`}
                            title={title}
                            className="mb-3"
                        >
                            {title}
                        </Link>
                    </div>
                    <div className="card-text">
                        Prix : <FormattedNumber number={n} />
                    </div>
                </div>
            </div>
        </div>
    )
}