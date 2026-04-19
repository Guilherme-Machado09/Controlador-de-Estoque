<x-app-layout>
    <div x-data="{ openCreate: false }" class="py-12 bg-black min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="flex justify-between items-center mb-8 border-b border-yellow-500 pb-4">
                <h2 class="font-bold text-2xl text-yellow-500 uppercase tracking-widest shadow-yellow-500/50 drop-shadow-md">
                    Controle de Estoque
                </h2>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs text-gray-500 hover:text-red-500 transition font-bold uppercase tracking-widest">
                        [ Sair do Sistema ]
                    </button>
                </form>
            </div>

            @if(session('success'))
                <div class="mb-6 px-4 py-3 bg-gray-900 border border-yellow-500 text-yellow-400 font-bold rounded-sm shadow-md">
                    {{ session('success') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-6 px-4 py-3 bg-red-950 border border-red-500 text-red-400 font-bold rounded-sm shadow-md">
                    Erro ao salvar! Verifique se preencheu tudo corretamente.
                </div>
            @endif

            <div class="flex justify-between items-center mb-6">
                <div>
                    <a href="{{ route('produtos.index') }}" class="px-4 py-2 bg-gray-900 border border-gray-700 text-gray-300 font-bold hover:bg-gray-800 transition mr-2 text-sm uppercase">Todos</a>
                    <a href="{{ route('produtos.index', ['filtro' => 'baixo']) }}" class="px-4 py-2 bg-gray-950 border border-yellow-500 text-yellow-500 font-bold hover:bg-yellow-500 hover:text-black transition text-sm uppercase">⚠️ Estoque Baixo</a>
                </div>
                
                <button @click="openCreate = true" class="px-6 py-2 bg-yellow-500 text-black font-extrabold border border-yellow-500 hover:bg-white transition text-sm uppercase tracking-wide">
                    + Cadastrar Produto
                </button>
            </div>

            <div class="bg-gray-950 border border-yellow-500 shadow-lg rounded-sm overflow-hidden">
                <table class="w-full text-left text-gray-300 table-fixed">
                    <thead class="bg-gray-900 border-b border-yellow-500 text-yellow-500 uppercase text-xs tracking-wider font-bold">
                        <tr>
                            <th class="px-4 py-4 w-1/5">Produto</th>
                            <th class="px-4 py-4 w-1/3">Detalhes</th>
                            <th class="px-4 py-4 w-1/6">Categoria</th>
                            <th class="px-4 py-4 w-24 text-center">Qtd</th>
                            <th class="px-4 py-4 w-32 text-center">Preço (R$)</th>
                            <th class="px-4 py-4 text-right">Ações</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @forelse($produtos as $produto)
                        <tr class="border-b border-gray-800 hover:bg-gray-900 transition">
                            <td class="px-4 py-4 font-bold text-white truncate" title="{{ $produto->nome }}">{{ $produto->nome }}</td>
                            
                            <td class="px-4 py-4 text-gray-400 text-xs">
                                <div class="line-clamp-2" title="{{ $produto->descricao }}">
                                    {{ $produto->descricao ?: '-' }}
                                </div>
                            </td>

                            <td class="px-4 py-4 text-gray-400 truncate" title="{{ $produto->categoria }}">{{ $produto->categoria }}</td>
                            <td class="px-4 py-4 text-center">
                                @if($produto->quantidade <= 5)
                                    <span class="text-red-500 font-bold text-base drop-shadow-md">{{ $produto->quantidade }}</span>
                                @else
                                    <span class="text-yellow-400 font-bold text-base">{{ $produto->quantidade }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 font-mono text-gray-400 text-center">{{ number_format($produto->preco, 2, ',', '.') }}</td>
                            <td class="px-4 py-4 text-right font-bold uppercase text-xs space-x-3">
                                
                                <div x-data="{ openEdit: false }" class="inline-block">
                                    <button @click="openEdit = true" class="text-yellow-500 hover:text-white transition">Editar</button>
                                    
                                    <div x-show="openEdit" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm text-left">
                                        <div @click.away="openEdit = false" class="bg-gray-950 border border-yellow-500 p-6 max-w-2xl w-full shadow-[0_0_30px_rgba(234,179,8,0.2)]">
                                            <div class="flex justify-between items-center mb-6 border-b border-gray-800 pb-2">
                                                <h3 class="text-xl font-bold text-yellow-500 uppercase tracking-widest">Editar: {{ $produto->nome }}</h3>
                                                <button @click="openEdit = false" class="text-gray-500 hover:text-red-500">[ X ]</button>
                                            </div>
                                            <form action="{{ route('produtos.update', $produto->id) }}" method="POST" class="space-y-4">
                                                @csrf @method('PUT')
                                                <div class="grid grid-cols-2 gap-4">
                                                    <div><label class="block text-yellow-500 text-xs mb-1">Nome</label><input type="text" name="nome" value="{{ $produto->nome }}" required class="w-full bg-gray-900 text-white border-gray-700 focus:border-yellow-500 focus:ring-0 p-2"></div>
                                                    <div><label class="block text-yellow-500 text-xs mb-1">Categoria</label><input type="text" name="categoria" value="{{ $produto->categoria }}" required class="w-full bg-gray-900 text-white border-gray-700 focus:border-yellow-500 focus:ring-0 p-2"></div>
                                                    <div><label class="block text-yellow-500 text-xs mb-1">Qtd</label><input type="number" name="quantidade" value="{{ $produto->quantidade }}" required class="w-full bg-gray-900 text-white border-gray-700 focus:border-yellow-500 focus:ring-0 p-2"></div>
                                                    <div><label class="block text-yellow-500 text-xs mb-1">Preço</label><input type="number" name="preco" step="0.01" value="{{ $produto->preco }}" required class="w-full bg-gray-900 text-white border-gray-700 focus:border-yellow-500 focus:ring-0 p-2"></div>
                                                    <div class="col-span-2"><label class="block text-yellow-500 text-xs mb-1">Fornecedor</label><input type="text" name="fornecedor" value="{{ $produto->fornecedor }}" required class="w-full bg-gray-900 text-white border-gray-700 focus:border-yellow-500 focus:ring-0 p-2"></div>
                                                    <div class="col-span-2"><label class="block text-yellow-500 text-xs mb-1">Descrição</label><textarea name="descricao" rows="2" class="w-full bg-gray-900 text-white border-gray-700 focus:border-yellow-500 focus:ring-0 p-2">{{ $produto->descricao }}</textarea></div>
                                                </div>
                                                <div class="flex justify-end pt-4"><button type="submit" class="bg-yellow-500 text-black px-6 py-2 font-bold uppercase hover:bg-white transition">Salvar Alterações</button></div>
                                            </form>
                                        </div>
                                    </div>
                                </div>

                                <form action="{{ route('produtos.destroy', $produto) }}" method="POST" class="inline-block">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-gray-500 hover:text-red-500 transition" onclick="return confirm('Excluir este produto?')">Excluir</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="px-6 py-8 text-center text-yellow-600 font-bold uppercase">Nenhum produto cadastrado.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div x-show="openCreate" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm">
                <div @click.away="openCreate = false" class="bg-gray-950 border border-yellow-500 p-6 max-w-2xl w-full shadow-[0_0_30px_rgba(234,179,8,0.2)]">
                    
                    <div class="flex justify-between items-center mb-6 border-b border-gray-800 pb-2">
                        <h3 class="text-xl font-bold text-yellow-500 uppercase tracking-widest">Novo Produto</h3>
                        <button @click="openCreate = false" class="text-gray-500 hover:text-red-500 uppercase text-xs font-bold">[ Fechar ]</button>
                    </div>

                    <form action="{{ route('produtos.store') }}" method="POST" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-2 gap-4">
                            <div><label class="block text-yellow-500 text-xs mb-1">Nome</label><input type="text" name="nome" required class="w-full bg-gray-900 text-white border-gray-700 focus:border-yellow-500 focus:ring-0 p-2"></div>
                            <div><label class="block text-yellow-500 text-xs mb-1">Categoria</label><input type="text" name="categoria" required class="w-full bg-gray-900 text-white border-gray-700 focus:border-yellow-500 focus:ring-0 p-2"></div>
                            <div><label class="block text-yellow-500 text-xs mb-1">Quantidade</label><input type="number" name="quantidade" value="0" min="0" required class="w-full bg-gray-900 text-white border-gray-700 focus:border-yellow-500 focus:ring-0 p-2"></div>
                            <div><label class="block text-yellow-500 text-xs mb-1">Preço Unitário</label><input type="number" name="preco" step="0.01" min="0" required class="w-full bg-gray-900 text-white border-gray-700 focus:border-yellow-500 focus:ring-0 p-2"></div>
                            <div class="col-span-2"><label class="block text-yellow-500 text-xs mb-1">Fornecedor</label><input type="text" name="fornecedor" required class="w-full bg-gray-900 text-white border-gray-700 focus:border-yellow-500 focus:ring-0 p-2"></div>
                            <div class="col-span-2"><label class="block text-yellow-500 text-xs mb-1">Descrição (Opcional)</label><textarea name="descricao" rows="2" class="w-full bg-gray-900 text-white border-gray-700 focus:border-yellow-500 focus:ring-0 p-2"></textarea></div>
                        </div>
                        <div class="flex justify-end pt-4"><button type="submit" class="bg-yellow-500 text-black px-6 py-2 font-bold uppercase hover:bg-white transition">Salvar Produto</button></div>
                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>