                            <div class="form-group" >
                                <label for="type">Tipo</label>
                                <div class="field-row">
                                    <select name="type" id="type">
                                        <option value="phone">Teléfono</option>
                                        <option value="account">Número de Cuenta</option>
                                    </select>
                                </div>
                            </div>

                            <div>
                                <x-oca-text-input-form name="value" label="Teléfono/Cuenta" :value="$blacklist->value" />

                            </div>

                            <div class="form-group">
                                <label for="input-comments">Comentarios</label>
                                <div class="field-row">
                                    <textarea id="comments" name="comments"  class="block w-full " rows="2" ></textarea>
                                </div>
                                @error('comments')
                                    <div class="field-error" id="comments-error" data-error-for="comments">{{ $message }}</div>
                                @enderror

                                <div class="field-error" id="comments-error" data-error-for="comments"></div>
                            </div>

                            <div class="form-actions">
                                <x-oca-primary-button id="saveBtn">{{ __('Save') }}</x-oca-primary-button>
                                <x-nav-link-secondary-button :href="route('blacklist.index')">{{ __('Cancel') }}</x-nav-link-secondary-button>

                            </div>
