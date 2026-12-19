<x-layout>
    <x-page-heading>New Job</x-page-heading>

    <x-forms.form method="POST" action="/jobs">
        <x-forms.input label="Title" name="title" placeholder="CEO" />
        <x-forms.input label="Salary" name="salary" placeholder="80.000€" />
        <x-forms.input label="Location" name="location" placeholder="Florida" />

        <x-forms.select label="Schedule" name="schedule">
            <option>Part Time</option>
            <option>Full Time</option>
        </x-forms.select>
        
        <x-forms.input label="URL" name="url" placeholder="https://acme.com/jobs/ceo-wanted" />
        <x-forms.checkbox label="Feature" name="feature (Cost extra)" placeholder="featured" />

        <x-forms.devider />

        <x-forms.input label="Tags (comma seperated)" name="tags" placeholder="laracast, Video, education" />

        <x-forms.button>Publish</x-forms.button>

    </x-forms.form>    

</x-layout>