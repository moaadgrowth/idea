<x-layout>
    <div class="py-8 max-w-4xl mx-auto">
        <div class="flex justify-between items-center">
            <a
                href="{{ route('ideas.index') }}"
                class="flex items-center gap-x-2 text-sm font-medium"
            >
                <x-icons.arrow-back />
                Back to Ideas
            </a>

            <div class="gap-x-3 flex items-center">
                <button
                    x-data
                    class="btn btn-outlined"
                    @click="$dispatch('open-modal', 'edit-idea')"
                >
                    <x-icons.external />
                    Edit Idea
                </button>

                <form
                    method="POST"
                    action="{{ route('ideas.destroy', $idea) }}"
                >
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-outlined text-red-500">Delete</button>
                </form>
            </div>
        </div>

        <div class="mt-8 space-y-6">
            @if ($idea->image_path)
                <div class="rounded-lg overflow-hidden">
                    <img
                        src="{{ asset('storage/' . $idea->image_path) }}"
                        alt=""
                        class="w-full h-auto object-cover"
                    >
                </div>
            @endif
            <h1 class="font-bold text-4xl">{{ $idea->title }}</h1>

            <div class="flex gap-x-3 items-center">
                <x-idea.status-label :status="$idea->status->value"> {{ $idea->status->label() }} </x-idea.status-label>
                <div class="text-muted-foreground text-sm">{{ $idea->created_at->diffForHumans() }}</div>
            </div>

            @if ($idea->description)
                <x-card class="mt-6">
                    <div class="text-foreground max-w-none cursor-pointer">{{ $idea->description }}</div>
                </x-card>
            @endif

            @if ($idea->steps->count() > 0)
                <div>
                    <h2 class="font-bold text-xl mt-6">Actionable steps</h2>

                    <div class="mt-2 space-y-2">
                        @foreach ($idea->steps as $step)
                            <x-card>
                                <form
                                    method="POST"
                                    action="{{ route('steps.update', $step) }}"
                                >
                                    @csrf
                                    @method('PATCH')
                                    <div class="flex items-center gap-x-3">
                                        <button
                                            type="submit"
                                            role="checkbox"
                                            class="size-5 flex items-center justify-center rounded-lg text-primary-foreground border border-primary {{ $step->completed ? 'bg-primary text-primary-foreground' : 'bg-transparent text-foreground' }}"
                                        >&check;</button>
                                        <span
                                            class="{{ $step->completed ? 'line-through text-muted-foreground' : '' }}">{{ $step->description }}</span>
                                    </div>
                                </form>
                            </x-card>
                        @endforeach
                    </div>
                </div>
            @endif


            @if ($idea->links->count() > 0)
                <div>
                    <h2 class="font-bold text-xl mt-6">Links</h2>

                    <div class="mt-2 space-y-2">
                        @foreach ($idea->links as $link)
                            <x-card
                                :href="$link"
                                class="text-primary font-medium flex gap-x-3 items-center"
                            > <x-icons.external /> {{ $link }} </x-card>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
        <x-idea.modal :idea="$idea" />
    </div>
</x-layout>
