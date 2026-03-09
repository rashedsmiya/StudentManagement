import {usePage} from "@inertiajs/react";

export default function Students(){
    const {name, last_name} = usePage().props;
    return (
        <div>
            <h1>Students</h1>
            <p>Name: {name}</p>
            <p>Last Name: {last_name}</p>
        </div>
    )
}